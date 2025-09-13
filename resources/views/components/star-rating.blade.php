<!-- The only way to do great work is to love what you do. - Steve Jobs -->
 @if ($rating)
    @for ($i = 1; $i <= 5; $i++)
        {{ $i <= $rating ? '★' : '☆' }}
    @endfor
 @else
    <span class="text-sm text-gray-500">No rating yet</span>
 @endif