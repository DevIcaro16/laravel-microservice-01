<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Pagination\LengthAwarePaginator;

class Company extends Model
{

    use HasFactory;

    protected $fillable = [
        'category_id',
        'uuid',
        'name',
        'url',
        'whatsapp',
        'email',
        'phone',
        'facebook',
        'instagram',
        'youtube',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function getCompanies(string $filter = ''): LengthAwarePaginator
    {
        $companies = $this
            ->with('category')
            ->where(function ($query) use ($filter) {
                if (!empty($filter)) {
                    $query->where('name', 'LIKE', "%{$filter}%");
                    $query->orWhere('email', '=', $filter);
                    $query->orWhere('phone', '=', $filter);
                }
            })
            ->paginate();

        return $companies;
    }

}
