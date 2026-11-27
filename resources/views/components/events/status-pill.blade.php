@props([
    'status' => '',     {{-- Alpine expression resolving to a status string --}}
    'kind' => 'event',  {{-- event | order --}}
])
{{-- Status badge for event (published/draft/ended) or order (paid/pending) status.
     Mirrors events/react components/events/StatusPill.tsx. --}}
@php($map = $kind === 'order'
    ? ['paid' => 'success', 'pending' => 'warning']
    : ['published' => 'success', 'draft' => 'gray', 'ended' => 'error'])
@php($i18nKey = $kind === 'order' ? 'orderStatus' : 'eventStatus')
<span x-data="{ st: {{ $status }} }"
    class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
    :class="{
        'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500': @js($map)[st] === 'success',
        'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500': @js($map)[st] === 'warning',
        'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500': @js($map)[st] === 'error',
        'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300': @js($map)[st] === 'gray',
    }">
    <span class="h-1.5 w-1.5 rounded-full"
        :class="{
            'bg-success-500': @js($map)[st] === 'success',
            'bg-warning-500': @js($map)[st] === 'warning',
            'bg-error-500': @js($map)[st] === 'error',
            'bg-gray-400': @js($map)[st] === 'gray',
        }"></span>
    <span x-text="$t('{{ $i18nKey }}.' + st)"></span>
</span>
