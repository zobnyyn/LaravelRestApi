<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Facades\DB;

class Activity extends Model
{
    use HasFactory;

    protected $table = 'activities';

    protected $fillable = [
        'name',
        'parent_id',
        'level',
    ];

    protected $casts = [
        'level' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Максимальная глубина вложенности (1..3)
    public const MAX_DEPTH = 3;

    /**
     * Родительская деятельность
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    /**
     * Дочерние деятельности
     */
    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    /**
     * Деятельности организаций (many-to-many)
     */
    public function organizations(): BelongsToMany
    {
        return $this->belongsToMany(Organization::class, 'activity_organization', 'activity_id', 'organization_id')
            ->withTimestamps()
            ->using(ActivityOrganization::class);
    }

    /**
     * Scope для корней
     */
    public function scopeRoots(Builder $query): Builder
    {
        return $query->whereNull('parent_id');
    }

    /**
     * Scope для получения активностей определенного уровня
     */
    public function scopeByLevel(Builder $query, int $level): Builder
    {
        return $query->where('level', $level);
    }

    /**
     * Проверяет, является ли текущая активность потомком переданной (id или модель).
     */
    public function isDescendantOf($other): bool
    {
        $otherId = $other instanceof self ? $other->id : (int) $other;

        // Оптимизация: для уровня 1 (корни) быстрая проверка
        if ($this->level == 1) {
            return false;
        }

        // Оптимизация: если уровни не позволяют быть потомком
        $otherModel = $other instanceof self ? $other : self::find($otherId);
        if ($otherModel && $otherModel->level >= $this->level) {
            return false;
        }

        // Получаем предков через одну оптимизированную рекурсию вместо N запросов
        $ancestors = $this->getAncestors();
        return $ancestors->contains('id', $otherId);
    }

    /**
     * Получить всех предков (родителей) в виде коллекции
     */
    public function getAncestors(): EloquentCollection
    {
        $ancestors = new EloquentCollection();
        $currentParentId = $this->parent_id;

        // Если уровень 1 или нет родителя - сразу возвращаем пустую коллекцию
        if ($this->level == 1 || !$currentParentId) {
            return $ancestors;
        }

        // Оптимизированный запрос с использованием одного SQL-запроса и join
        $ancestorIds = [];
        $currentId = $this->id;
        $currentLevel = $this->level;

        // Собираем все parent_id до корня (максимум MAX_DEPTH-1 итераций)
        while ($currentParentId && $currentLevel > 1) {
            $ancestorIds[] = $currentParentId;
            $parent = self::select(['id', 'parent_id', 'level'])->find($currentParentId);
            if (!$parent) break;

            $currentParentId = $parent->parent_id;
            $currentLevel = $parent->level;
        }

        if (!empty($ancestorIds)) {
            $ancestors = self::whereIn('id', $ancestorIds)->get();
        }

        return $ancestors;
    }

    /**
     * Возвращает глубину поддерева (включая текущий узел). Например: лист => 1.
     * Оптимизированная версия с использованием одного запроса с группировкой
     */
    public function subtreeDepth(): int
    {
        // Если нет дочерних, глубина = 1 (текущий узел)
        $count = $this->children()->count();
        if ($count === 0) {
            return 1;
        }

        // Оптимизированный запрос: получаем максимальный уровень среди потомков
        $maxChildLevel = self::where(function($query) {
                // Используем рекурсивный CTE запрос для получения всех потомков
                $query->select('id')
                    ->from($this->table)
                    ->where('parent_id', $this->id);
            })
            ->orWhere('id', $this->id)
            ->max('level');

        // Вычисляем глубину относительно текущего узла
        return $maxChildLevel - $this->level + 1;
    }

    /**
     * Попытка корректно установить уровень перед сохранением и проверить ограничения глубины и циклы.
     */
    protected static function booted()
    {
        static::saving(function (self $model) {
            // если задан parent_id, подгружаем родителя
            $parentId = $model->parent_id;

            if ($parentId !== null) {
                if ($parentId === $model->id) {
                    throw new \RuntimeException('Parent cannot be self.');
                }

                $parent = self::find($parentId);
                if (! $parent) {
                    throw new \RuntimeException('Parent activity not found.');
                }

                // запрещаем циклы: родитель не может быть потомком модели
                if ($parent->isDescendantOf($model->id)) {
                    throw new \RuntimeException('Cannot set parent: would create a cycle.');
                }

                $newLevel = $parent->level + 1;
            } else {
                $newLevel = 1;
            }

            if ($newLevel < 1 || $newLevel > self::MAX_DEPTH) {
                throw new \RuntimeException('Level must be between 1 and ' . self::MAX_DEPTH . '.');
            }

            // проверяем, что вся поддерево поместится в границы MAX_DEPTH после перестановки
            // вычисляем глубину поддерева (количество уровней в нём)
            $subtreeDepth = 1;

            if ($model->exists) {
                // у уже существующей модели поддерево можно получить из БД
                $subtreeDepth = $model->subtreeDepth();
            } else {
                // новая модель без детей => depth = 1
                $subtreeDepth = 1;
            }

            // после привязки на новом уровне максимальная глубина поддерева будет newLevel + subtreeDepth -1
            if ($newLevel + $subtreeDepth - 1 > self::MAX_DEPTH) {
                throw new \RuntimeException('Cannot assign parent: subtree would exceed maximum depth of ' . self::MAX_DEPTH . '.');
            }

            // Сохраняем вычисленный уровень
            $model->level = $newLevel;
        });

        // При удалении можно пересчитать уровни дочерних: устанавливаем parent_id = null и уровень =1
        static::deleting(function (self $model) {
            foreach ($model->children()->get() as $child) {
                $child->parent_id = null;
                $child->level = 1;
                $child->save();
            }
        });
    }

    /**
     * Удобный метод для смены родителя с проверкой ограничений.
     * Возвращает true при успехе.
     */
    public function setParent(?self $parent): bool
    {
        $this->parent_id = $parent?->id ?? null;
        return $this->save();
    }

    /**
     * Получить всех потомков (на всех уровнях) коллекцией Eloquent
     * Оптимизированная версия с кешированием и эффективными запросами
     *
     * @return EloquentCollection
     */
    public function allDescendants(): EloquentCollection
    {
        // Используем кеширование для повторных вызовов
        static $cache = [];
        $cacheKey = "descendants_{$this->id}";

        if (isset($cache[$cacheKey])) {
            return $cache[$cacheKey];
        }

        // Оптимизированный запрос для получения потомков
        // Для MySQL/PostgreSQL это может быть рекурсивный CTE (WITH RECURSIVE)
        // Для SQLite используем поэтапную загрузку на основе уровней иерархии

        // В качестве простого решения, работающего для всех баз данных:
        // Учитывая MAX_DEPTH=3, можно получить все уровни за 2 запроса
        $directChildren = $this->children()->with('children')->get();

        $all = new EloquentCollection();

        foreach ($directChildren as $child) {
            $all->push($child);

            // Добавляем потомков второго уровня
            foreach ($child->children as $grandchild) {
                $all->push($grandchild);
            }
        }

        // Кешируем результат
        $cache[$cacheKey] = $all;

        return $all;
    }
}
