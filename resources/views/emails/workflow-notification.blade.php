<div style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; max-width: 600px; margin: 0 auto;">
    <h2 style="color: #1e293b; margin-bottom: 16px;">{{ $title }}</h2>

    <p>{{ $greeting }}</p>

    <p style="color: #334155; line-height: 1.6;">{{ $bodyMessage }}</p>

    @if (!empty($details))
        <div style="background-color: #f1f5f9; border-left: 4px solid #3b82f6; padding: 16px; margin: 20px 0;">
            @foreach ($details as $label => $value)
                <p style="margin: 6px 0; color: #1e293b;">
                    <strong>{{ $label }}:</strong> {{ $value }}
                </p>
            @endforeach
        </div>
    @endif

    @if ($actionText && $actionUrl)
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ $actionUrl }}"
               style="display: inline-block; background-color: #3b82f6; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 8px; font-weight: 500;">
                {{ $actionText }}
            </a>
        </div>
    @endif

    <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 30px 0;">

    <p style="color: #64748b; font-size: 12px;">
        Terima kasih,<br>
        {{ config('app.name') }} - IT Helpdesk Ticketing System
    </p>
</div>