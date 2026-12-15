<header class="kpi-page-header reveal" style="--i:1">
    <div class="kpi-page-title-group">
        @if(!empty($eyebrow))
            <span class="kpi-eyebrow">{{ $eyebrow }}</span>
        @endif
        <h1 class="kpi-page-title">{{ $title }}</h1>
        @if(!empty($subtitle))
            <p class="kpi-page-subtitle">{{ $subtitle }}</p>
        @endif
    </div>

    @if(!empty($chips))
        <div class="kpi-summary-bar">
            {!! $chips !!}
        </div>
    @endif
</header>