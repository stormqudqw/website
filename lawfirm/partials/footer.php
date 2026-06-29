    <footer class="site-footer">
        <div class="container footer-grid">
            <div class="footer-col">
                <div class="logo logo--footer">
                    <span class="logo-mark">ПС</span>
                    <span class="logo-text"><?= htmlspecialchars(COMPANY_NAME) ?></span>
                </div>
                <p class="footer-about">
                    Юридическая поддержка бизнеса и частных лиц. Защищаем ваши
                    интересы на каждом этапе — от консультации до суда.
                </p>
            </div>

            <div class="footer-col">
                <h4>Разделы</h4>
                <ul class="footer-nav">
                    <li><a href="index.php">Главная</a></li>
                    <li><a href="services.php">Услуги</a></li>
                    <li><a href="team.php">Команда</a></li>
                    <li><a href="reviews.php">Отзывы</a></li>
                    <li><a href="contacts.php">Контакты</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Контакты</h4>
                <ul class="footer-contacts">
                    <li><a href="tel:<?= preg_replace('/[^+\d]/', '', COMPANY_PHONE) ?>"><?= htmlspecialchars(COMPANY_PHONE) ?></a></li>
                    <li><a href="mailto:<?= htmlspecialchars(COMPANY_EMAIL) ?>"><?= htmlspecialchars(COMPANY_EMAIL) ?></a></li>
                    <li><?= htmlspecialchars(COMPANY_ADDRESS) ?></li>
                </ul>
                <a class="btn btn-accent" href="#" data-open-consult>Заказать консультацию</a>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                © <?= date('Y') ?> <?= htmlspecialchars(COMPANY_NAME) ?>. Все права защищены.
            </div>
        </div>
    </footer>

    <?php require __DIR__ . '/consultation.php'; ?>

    <script src="assets/js/main.js"></script>
</body>
</html>
