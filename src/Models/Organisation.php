<?php

namespace Rminchrist\Organisations\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Organisation extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'parent_id'];

    // Parent relation
    public function parent(): BelongsTo
    {
        return $this->belongsTo(config('organisations.model'), 'parent_id');
    }

    // Children relation
    public function children(): HasMany
    {
        return $this->hasMany(config('organisations.model'), 'parent_id');
    }

    // Get all ancestors recursively (bottom → top)
    public function ancestors()
    {
        $ancestors = collect([]);
        $parent = $this->parent;
        while ($parent) {
            $ancestors->push($parent);
            $parent = $parent->parent;
        }
        return $ancestors;
    }

    // Get all descendants recursively (top → bottom)
    public function descendants()
    {
        $descendants = collect([]);

        foreach ($this->children as $child) {
            $descendants->push($child);
            $descendants = $descendants->merge($child->descendants());
        }

        return $descendants;
    }

     // Get all ancestors using SQL CTE
    public function ancestorsQuery()
    {
        $sql = "
            WITH RECURSIVE ancestors AS (
                SELECT * FROM organisations WHERE id = ?
                UNION ALL
                SELECT o.* FROM organisations o
                INNER JOIN ancestors a ON a.parent_id = o.id
            )
            SELECT * FROM ancestors WHERE id != ?
        ";

        return DB::select($sql, [$this->id, $this->id]);
    }

    // Get all descendants using SQL CTE
    public function descendantsQuery()
    {
        $sql = "
            WITH RECURSIVE descendants AS (
                SELECT * FROM organisations WHERE id = ?
                UNION ALL
                SELECT o.* FROM organisations o
                INNER JOIN descendants d ON o.parent_id = d.id
            )
            SELECT * FROM descendants WHERE id != ?
        ";

        return DB::select($sql, [$this->id, $this->id]);
    }
}
