<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Unguarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


#[Table('forum_categories')]
#[Unguarded]
class ForumCategories extends Model
{
    public function categorySubscriptions(): BelongsTo
    {
        return $this->ForumCategorySubscription(User::class);
    }

}
