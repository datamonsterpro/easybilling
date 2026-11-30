<h3 class="mt-5">Смотрите кейсы на нашем канале</h3>

<iframe id="tgw_<?= $this->context->widgetId ?>" frameborder="0" scrolling="no" horizontalscrolling="no"
        verticalscrolling="no"
        width="100%" height="540px" async></iframe>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.getElementById("tgw_<?= $this->context->widgetId ?>").setAttribute("src", "https://tgwidget.com/channel/v2.0/?id=<?= $this->context->widgetId ?>")
    })
</script>
