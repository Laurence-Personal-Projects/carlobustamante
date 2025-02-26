<!-- Calendly badge widget begin (INITIAL WIDGET) -->
<!-- <link href="https://assets.calendly.com/assets/external/widget.css" rel="stylesheet">
<script src="https://assets.calendly.com/assets/external/widget.js" type="text/javascript" async></script>
<script type="text/javascript">window.onload = function() { Calendly.initBadgeWidget({ url: 'https://calendly.com/bustamante-carlo/15min', text: 'Book a 15 min chat', color: '#374581', textColor: '#ffffff' }); }</script> -->
<!-- Calendly badge widget end -->

<!-- Calendly widget -->
<link href="https://assets.calendly.com/assets/external/widget.css" rel="stylesheet">
<script src="https://assets.calendly.com/assets/external/widget.js" type="text/javascript" async></script>
<style>
  /* Custom floating button */
  .calendly-custom-button {
    position: fixed;
    bottom: 15px;
    right: 15px;
    background-color:#B08D2E;
    color: white;
    padding: 15px;
    border-radius: 50%;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    font-size:20px;
    cursor: pointer;
    z-index:97;
  }
</style>

<!-- Custom button -->
<div class="calendly-custom-button" onclick="Calendly.showPopupWidget('https://calendly.com/bustamante-carlo/15min')">
  <i class="fa-solid fa-message"></i>
</div>