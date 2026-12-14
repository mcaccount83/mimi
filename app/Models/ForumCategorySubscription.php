<?php

// app/Models/ForumCategorySubscription.php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Unguarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\URL;

#[Table('forum_category_subscriptions')]
#[Unguarded]
class ForumCategorySubscription extends Model
{
    public function user(): BelongsTo
    {
        return $this->ForumCategorySubscription(User::class);
    }

    public function forumCategories(): HasMany
    {
        return $this->hasMany(ForumCategories::class);
    }

    public static function unsubscribeUrl(string $email): string
    {
        return URL::signedRoute('public.unsubscribe.confirm', ['email' => $email]);
    }
}
