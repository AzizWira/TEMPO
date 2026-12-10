@props(['percent' => 0, 'label' => 'Tepat waktu'])
<div class="progress-ring" style="--progress: {{ max(0,min(100,$percent)) }}"><div><strong>{{ $percent }}<span>%</span></strong><small>{{ $label }}</small></div></div>
