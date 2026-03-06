</section>
<?php require_once($_SERVER['DOCUMENT_ROOT'] . "/layout/sidebarRight.php"); ?>

</div>
</div>
</main>
<?php
$tag = date("l");
$tage = [
    "Monday" => "Montag",
    "Tuesday" => "Dienstag",
    "Wednesday" => "Mittwoch",
    "Thursday" => "Donnerstag",
    "Friday" => "Freitag",
    "Saturday" => "Samstag",
    "Sunday" => "Sonntag"
];
$todayDay = $tage[$tag] . "," ?? $tag . ",";
?>

<footer class="px-3 pb-3">
    <div class="ui-box p-3 d-flex flex-column flex-md-row gap-2 align-items-md-center justify-content-between">
        <div class="small text-muted d-none d-md-block">
            <?= $todayDay; ?> <span data-controller="curren-time"><span data-curren-time-target="time"></span></span> Uhr<br /><?php echo date("d.m.Y"); ?>
        </div>

        <div class="small text-muted">
            <p class="p-0 m-0 text-center"><span class="d-md-none d-lg-inline">Copyright</span> 2006 - 2026 by Sven Oliver Berger.</p>
            <p class="p-0 m-0 d-none d-lg-inline text-lg-center">Diese Seite wurde erstellt mit ganz viel ❤️, 🎧 und 🍔</p>
            <p class="p-0 m-0 d-block d-lg-none text-center">Mit ganz viel ❤️, 🎧 und 🍔 erstellt.</p>
        </div>

        <div class="d-flex gap-3 small">
            <a href="#" class="link-secondary text-decoration-none">Impressum</a>
            <a href="#" class="link-secondary text-decoration-none">Datenschutz</a>
            <a href="#" class="link-secondary text-decoration-none">Kontakt</a>
        </div>
    </div>
</footer>

<script src="/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="/assets/fontawesome/js/all.min.js"></script>
<script type="module" src="/js/stimulus.js"></script>
<script src="/assets/ckeditor/ckeditor5.umd.js"></script>
<script src="/assets/ckeditor/translations/de.umd.js"></script>
<script src="/js/ckeditor.js"></script>
<script src="/assets/highlight/highlight.min.js"></script>
<script src="/js/highlight.js"></script>


</body>

</html>