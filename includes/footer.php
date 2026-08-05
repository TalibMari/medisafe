</main>
<div class="chatbot-widget" id="chatbotWidget">
    <button class="chatbot-toggle" id="chatbotToggle" aria-label="Open AI health assistant">
        <i class="bi bi-robot"></i>
    </button>
    <div class="chatbot-panel" id="chatbotPanel">
        <div class="chatbot-head">
            <div>
                <strong>RxSafeCheck AI Helper</strong>
                <span>Symptom guidance</span>
            </div>
            <button id="chatbotClose" aria-label="Close chatbot"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="chatbot-body" id="chatMessages">
            <div class="bot-message">Tell me your symptom, for example: "I have fever". I can suggest common OTC options and safety steps.</div>
        </div>
        <form class="chatbot-input" id="chatForm">
            <input id="chatInput" placeholder="Write your symptom..." autocomplete="off">
            <button aria-label="Send"><i class="bi bi-send"></i></button>
        </form>
    </div>
</div>
<footer class="site-footer mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <img src="<?= e(url('/assets/img/rxsafecheck-logo.svg')) ?>" alt="RxSafeCheck" width="42" height="42">
                    <h4 class="mb-0">RxSafeCheck</h4>
                </div>
                <p class="footer-muted">Online pharmacy, prescription upload, AI symptom guidance, parcel tracking, and drug interaction safety checks in one patient-first platform.</p>
                <div class="d-flex gap-2">
                    <span class="footer-social"><i class="bi bi-facebook"></i></span>
                    <span class="footer-social"><i class="bi bi-instagram"></i></span>
                    <span class="footer-social"><i class="bi bi-whatsapp"></i></span>
                </div>
            </div>
            <div class="col-sm-6 col-lg-2">
                <h6>Quick Links</h6>
                <a href="<?= e(url('/index.php')) ?>">Home</a>
                <a href="<?= e(url('/shop.php')) ?>">Shop</a>
                <a href="<?= e(url('/checker.php')) ?>">Drug Checker</a>
                <a href="<?= e(url('/tracking.php')) ?>">Track Parcel</a>
            </div>
            <div class="col-sm-6 col-lg-3">
                <h6>Patient Services</h6>
                <a href="<?= e(url('/prescription-upload.php')) ?>">Prescription Upload</a>
                <a href="<?= e(url('/cart.php')) ?>">Cart Safety Review</a>
                <a href="<?= e(url('/orders.php')) ?>">Order History</a>
                <a href="<?= e(url('/register.php')) ?>">Create Account</a>
            </div>
            <div class="col-lg-3">
                <h6>Safety Notice</h6>
                <p class="footer-muted">RxSafeCheck is a project demo. Always consult a doctor or pharmacist before using prescription medicines or combining multiple drugs.</p>
                <div class="footer-emergency"><i class="bi bi-exclamation-triangle me-2"></i>For emergencies, seek urgent medical care.</div>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; <?= date('Y') ?> RxSafeCheck. All rights reserved.</span>
            <span>Built for safer online pharmacy workflows.</span>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(url('/assets/js/app.js')) ?>"></script>
</body>
</html>
