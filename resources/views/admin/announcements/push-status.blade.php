@if (! $announcement->push_enabled)
    <span class="fb-ops-muted">Push yok</span>
@elseif ($announcement->push_sent_at)
    <span @class(['fb-ops-warning' => $announcement->push_failure_count > 0])>Push: {{ $announcement->push_success_count }} cihaza ulaştı{{ $announcement->push_failure_count > 0 ? ", {$announcement->push_failure_count} hata" : '' }}</span>
@elseif ($announcement->isExpired())
    <span class="fb-ops-muted">Push gönderilmeden süresi doldu</span>
@else
    <span>Push {{ $announcement->isScheduled() ? 'planlandı' : 'sırada' }}</span>
@endif
