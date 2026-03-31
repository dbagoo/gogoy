    <!-- Footer -->
    <div class="footer">
        <div class="footer-container">
            <div class="footer-column">
                <h4>Контакты</h4>
                <?php if (is_active_sidebar('footer_contacts')) : ?>
                    <?php dynamic_sidebar('footer_contacts'); ?>
                <?php else : ?>
                    <p>📞 +7 (912) 123-45-67</p>
                    <p>✉️ info@gogoy.fit</p>
                    <p>📍 г. Москва, ул. Фитнес-центр, д. 10</p>
                    <p>⏰ Ежедневно 7:00–23:00</p>
                <?php endif; ?>
            </div>
            
            <div class="footer-column">
                <h4>Мы в соцсетях</h4>
                <?php if (is_active_sidebar('footer_social')) : ?>
                    <?php dynamic_sidebar('footer_social'); ?>
                <?php else : ?>
                    <a href="https://vk.com/gogoy_fit" target="_blank">ВКонтакте</a>
                    <a href="https://t.me/gogoy_fit" target="_blank">Telegram</a>
                    <a href="https://instagram.com/gogoy_fit" target="_blank">Instagram</a>
                <?php endif; ?>
            </div>
            
            <div class="footer-column">
                <h4>Карта проезда</h4>
                <div class="map">
                    <iframe src="https://yandex.ru/map-widget/v1/?um=constructor%3A&source=constructor" width="100%" height="150" frameborder="0"></iframe>
                </div>
            </div>
        </div>
        <div class="copyright">
            <p>&copy; <?php echo date('Y'); ?> GO GOY Фитнес-центр. Все права защищены.</p>
        </div>
    </div>

    <div class="marquee-bar">
        <marquee behavior="scroll" direction="left" scrollamount="4">
            📞 +7 (912) 123-45-67 | ✉️ info@gogoy.fit | ⏰ Ежедневно 7:00–23:00 | Разработчик: Крюкова Д.Я.
        </marquee>
    </div>

    <?php wp_footer(); ?>
</body>
</html>