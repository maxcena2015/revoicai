@component('mail::message')

{{ $content }}

<br>
@component('mail::footer')

<div align="center"><b>{!! __('email/freeListing.footer_1') !!}</b></div>
<br>
<div align="center">{!! __('email/freeListing.footer_2') !!}</div>
<br>
<div align="center"><b>{!! __('email/freeListing.footer_3') !!}</b></div>
<div align="center">{!! __('email/freeListing.footer_4') !!}</div>

@endcomponent

@endcomponent