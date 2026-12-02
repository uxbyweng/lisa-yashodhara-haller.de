    </main>
<!--
=====================================================
    Footer
=====================================================
-->
<div class="footer-style-ten theme-basic-footer zn2 position-relative mt-100">
    <div class="container">
        <div class="inner-wrapper">
            <div class="row justify-content-between">
                <div class="col-lg-4 footer-intro mb-40">
                    <h3 class="fs-24 footer-title text-white fw-500">
                        Prof. Dr. Lisa Yashodhara Haller
                    </h3>
                    <ul class="social-icon d-flex social-icon style-none mt-20">
                        <li>
                            <a href="https://www.linkedin.com/in/dr-lisa-yashodhara-haller-22122699/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn-Profil (öffnet in neuem Tab)">
                                <strong>in</strong>
                            </a>
                        </li>
                        <li>
                            <a href="https://www.researchgate.net/profile/Lisa-Haller" target="_blank" rel="noopener noreferrer" aria-label="ResearchGate-Profil (öffnet in neuem Tab)">
                                <strong>RG</strong>
                            </a>
                        </li>
                        <li>
                            <a href="https://orcid.org/0000-0001-5094-207X" target="_blank" rel="noopener noreferrer" aria-label="ORCID-Profil (öffnet in neuem Tab)">
                                <strong>iD</strong>
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-3 col-sm-6 mb-30">
                    <h3 class="fs-24 footer-title text-white fw-500">
                        About 
                    </h3>
                    <ul class="footer-nav-link style-none">
                        <li>
                            <a href="/about/">About</a>
                        </li>
                        <li>
                            <a href="/contact/">
                                Kontakt
                            </a>
                        </li>
                        <li>
                            <a href="/imprint/">
                                Impressum
                            </a>
                        </li>
                        <li>
                            <a href="/privacy/">
                                Datenschutz
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-3 col-sm-6 mb-30">
                    <h3 class="fs-24 footer-title text-white fw-500">
                        Forschung
                    </h3>
                    <ul class="footer-nav-link style-none">
                        <li>
                            <a href="/projects/">
                                Projekte
                            </a>
                        </li>
                        <li>
                            <a href="/publications/">
                                Publikationen
                            </a>
                        </li>
                        <li>
                            <a href="/press-media/">
                                Presse &amp; Medien
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-3 col-sm-6 mb-30">
                    <h3 class="fs-24 footer-title text-white fw-500">
                        Lehre
                    </h3>
                     <ul class="footer-nav-link style-none">
                        <li>
                            <a href="/courses/">
                                Lehrveranstaltungen
                            </a>
                         </li>
                         <li>
                             <a href="/talks-and-workshops/">
                                Vorträge & Workshops
                            </a>
                         </li>
                        </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<button class="scroll-top" aria-label="Zurück nach oben">
    <i class="bi"><svg width="1em" height="1em" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M8 12a.5.5 0 0 0 .5-.5V5.707l2.146 2.147a.5.5 0 0 0 .708-.708l-3-3a.5.5 0 0 0-.708 0l-3 3a.5.5 0 1 0 .708.708L7.5 5.707V11.5a.5.5 0 0 0 .5.5"/></svg></i>
</button>
</div>
<!-- JAVASCRIPT -->
<script src="/vendor/jquery.min.js"></script>
<!-- MoreLess -->
<script src="<?= asset('/js/moreless.js') ?>"></script>
<script>
$(function () {
  $(".foldable").moreLess({
    moreLabel: "... Mehr lesen",
    lessLabel: "... Weniger lesen",
    moreClass: "read-more-link",
    lessClass: "read-less-link",
    wordsCount: 20,
  });
});
</script>
<!-- Bootstrap JS -->
<script src="/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- Fancybox -->
<script src="/vendor/fancybox/dist/jquery.fancybox.min.js"></script>
<!-- isotop -->
<script src="/vendor/isotope.pkgd.min.js?v=3.0.6"></script>
<!-- validator js -->
<script src="/vendor/validator.js"></script>
<!-- Custom js -->
<script src="<?= asset('/js/email.js') ?>"></script>
<script src="<?= asset('/js/theme.js') ?>"></script>



</body>
</html>
