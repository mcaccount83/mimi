@component('mail::message')
# {{ $category->title }} | {{ $type === 'thread' ? 'New Thread Posted' : 'New Reply Posted' }}

## {{ $thread->title }}

{!! $post->content !!}

**Posted by:**
{!! $authorNameWithPosition !!}

---

@component('mail::button', ['url' => $thread->route])
View Thread
@endcomponent

To stop receiving these emails, [unsubscribe from all forum lists]({{ $unsubscribeUrl }}),
or log into MIMI and manage individual lists under "Update Profile."
@endcomponent

