<?php
// Этот файл отвечает за отображение главной страницы
get_header(); ?>

<section id="about" class="hidden">
    <h2 class="about_chop">
        Рунг на страже более <span class="highlight">10 лет</span><br>
        Работаем с <span class="highlight">2007 года</span>
    </h2>
    <p class="default_text">Успели поработать с:</p>

    <div class="card-carousel" id="main-card">
        <div class="cards">
            <div class="card">
                <img src="<?php echo get_template_directory_uri(); ?>/image/amurskayates.png" alt="Объекты Управления Делами Президента России" />
                <h3 class="about_chop card_main">Охрана Амурской (Свободненской) ТЭС</h3>
                <p class="default_text main">Реализованном на территории площадью более <span class="highlight">100 га</span> в сложных условиях холмистого рельефа и крайнего севера.</p>
            </div>
            <div class="card">
                <img src="<?php echo get_template_directory_uri(); ?>/image/gosgransobstvennost.png" alt="Объекты Управления Делами Президента России" />
                <h3 class="about_chop card_main"><span class="highlight">Объектами Управления</span> Делами Президента России</h3>
                <p class="default_text main">«Госзагрансобственность»</p>
            </div>
            <div class="card">
                <img src="<?php echo get_template_directory_uri(); ?>/image/mchsru.png" alt="Объекты МЧС России" />
                <h3 class="about_chop card_main">Объектами <span class="highlight">МЧС России</span></h3>
                <p class="default_text main">Центр психологической помощи, комендатура МЧС РФ</p>
            </div>
            <div class="card">
                <img src="<?php echo get_template_directory_uri(); ?>/image/sklif.png" alt="Объекты жизнеобеспечения Москвы" />
                <h3 class="about_chop card_main">Объектами жизнеобеспечения <span class="highlight">Москвы</span></h3>
                <p class="default_text main">НИИ скорой помощи им. Н.В. Склифосовского</p>
            </div>
            <div class="card">
                <img src="<?php echo get_template_directory_uri(); ?>/image/sochelp.png" alt="Центры социальной помощи" />
                <h3 class="about_chop card_main">Центрами <span class="highlight">социальной помощи</span></h3>
                <p class="default_text main">Детские приюты, школы и ряд других</p>
            </div>
            <div class="card">
                <img src="<?php echo get_template_directory_uri(); ?>/image/budapro.png" alt="Будапро-Завод № 1" />
                <h3 class="about_chop card_main">«Будапро-Завод № 1»</h3>
                <p class="default_text main">Электростанция на альтернативном источнике питания</p>
            </div>
            <div class="card">
                <img src="<?php echo get_template_directory_uri(); ?>/image/speczavod.png" alt="Спецзавод № 2" />
                <h3 class="about_chop card_main">«Спецзавод № 2»</h3>
                <p class="default_text main">Действующий завод</p>
            </div>
            <div class="card">
                <img src="<?php echo get_template_directory_uri(); ?>/image/ecotehprom.png" alt="Объекты ГУП «Экотехпром»" />
                <h3 class="about_chop card_main">Объектами ГУП «Экотехпром»</h3>
                <p class="default_text main">Автобазы, перегрузочно-сортировочные станции, полигоны ТБО</p>
            </div>
            <div class="card">
                <img src="<?php echo get_template_directory_uri(); ?>/image/energy.png" alt="Строящиеся энергоблоки" />
                <h3 class="about_chop card_main">Строящимися энергоблоками</h3>
                <p class="default_text main">На 4-х ТЭЦ и распределительная подстанция 330/220/110/10 - Смоленск</p>
            </div>
        </div>
        <button class="prev">&lt;</button>
        <button class="next">&gt;</button>
    </div>

    <h2 class="about_chop hidden">
        Почему именно мы?</span>
    </h2>

    <script>
        const cards = document.querySelector('.cards');
        const prevButton = document.querySelector('.prev');
        const nextButton = document.querySelector('.next');

        let currentPosition = 0;
        const cardWidth = document.querySelector('.card').offsetWidth + 20; // Ширина карточки + отступы
        const totalCards = document.querySelectorAll('.card').length;

        // Дублирование карточек для бесконечного листания
        const firstSet = cards.innerHTML; // Сохраняем оригинальный HTML
        cards.innerHTML += firstSet; // Добавляем в конец
        cards.innerHTML = firstSet + cards.innerHTML; // Добавляем в начало

        // Обновление общего количества карточек
        const allCards = document.querySelectorAll('.card');
        const totalAllCards = allCards.length;

        // Функции для перелистывания
        function moveNext() {
            currentPosition -= cardWidth;

            // Если дошли до конца, возвращаемся к началу
            if (Math.abs(currentPosition) >= cardWidth * (totalCards)) {
                currentPosition = 0; // Сбрасываем позицию
                cards.style.transition = 'none'; // Убираем анимацию
                cards.style.transform = `translateX(${currentPosition}px)`;
                setTimeout(() => {
                    cards.style.transition = 'transform 0.5s ease'; // Восстанавливаем анимацию
                }, 50);
            } else {
                cards.style.transform = `translateX(${currentPosition}px)`;
            }
        }

        function movePrev() {
            currentPosition += cardWidth;

            // Если дошли до начала, возвращаемся к концу
            if (currentPosition > 0) {
                currentPosition = -cardWidth * (totalCards - 1); // Устанавливаем позицию в конец
                cards.style.transition = 'none'; // Убираем анимацию
                cards.style.transform = `translateX(${currentPosition}px)`;
                setTimeout(() => {
                    cards.style.transition = 'transform 0.5s ease'; // Восстанавливаем анимацию
                }, 50);
            } else {
                cards.style.transform = `translateX(${currentPosition}px)`;
            }
        }

        // Обработчики кнопок
        prevButton.addEventListener('click', movePrev);
        nextButton.addEventListener('click', moveNext);

        // Добавление сенсорного управления
        let startX = 0;
        let endX = 0;

        cards.addEventListener('touchstart', (event) => {
            startX = event.touches[0].clientX; // Запоминаем начальную позицию
        });

        cards.addEventListener('touchmove', (event) => {
            endX = event.touches[0].clientX; // Отслеживаем движение
        });

        cards.addEventListener('touchend', () => {
            if (startX > endX + 50) {
                // Сдвиг влево
                moveNext();
            } else if (startX < endX - 50) {
                // Сдвиг вправо
                movePrev();
            }
        });

    </script>

    <style>
        @media (max-width: 768px) {
            section {
                width: 163%;
                margin-left: 6%;
            }
            .card-carousel {
                width: 100% !important;
            }
            .reasons {
                margin-left: 6%;
            }
            .services {
                padding: 30px !important;
                margin-left: 6%;
            }
            .reviews-container {
                margin-left: 6%;
        }

        }
    </style>
</section>

<section class="reasons">
    <div class="reason-card hidden">
        <div class="reason-text">
            <h3>Более 10 лет на страже безопасности</h3>
            <p>ЧОП "РУНГ" — это компания, где дорожат репутацией. Мы защищаем интересы наших клиентов более 10 лет, обслуживая ключевые объекты государственной важности и частного сектора.</p>
        </div>
        <div class="reason-image">
            <img src="<?php echo get_template_directory_uri(); ?>/image/10years.png" alt="Опыт более 10 лет">
        </div>
    </div>
    <div class="reason-card hidden">
        <div class="reason-text">
            <h3>Клиенты государственного уровня</h3>
            <p>Наша компания работает с такими объектами, как Управление Делами Президента России, МЧС РФ, научно-исследовательские институты и социальные учреждения.</p>
        </div>
        <div class="reason-image">
            <img src="<?php echo get_template_directory_uri(); ?>/image/goscastle.png" alt="Клиенты государственного уровня">
        </div>
    </div>
    <div class="reason-card hidden">
        <div class="reason-text">
            <h3>Современные технологии и индивидуальный подход</h3>
            <p>Мы используем новейшие системы безопасности, интегрированные решения видеонаблюдения, контроля доступа и охранной сигнализации. Наш подход адаптирован под специфику каждого объекта.</p>
        </div>
        <div class="reason-image">
            <img src="<?php echo get_template_directory_uri(); ?>/image/magicsafe.png" alt="Современные технологии">
        </div>
    </div>
    <div class="reason-card hidden">
        <div class="reason-text">
            <h3>Комплексное обслуживание объектов</h3>
            <p>Мы охватываем все аспекты безопасности: от защиты стратегически важных объектов до социальных учреждений и транспортной инфраструктуры.</p>
        </div>
        <div class="reason-image">
            <img src="<?php echo get_template_directory_uri(); ?>/image/complexsafe.png" alt="Комплексное обслуживание">
        </div>
    </div>
    <div class="reason-card hidden">
        <div class="reason-text">
            <h3>Квалифицированная команда и круглосуточная поддержка</h3>
            <p>Наши сотрудники проходят строгий отбор и обучение. Мы работаем 24/7, чтобы вы чувствовали себя защищёнными в любое время.</p>
        </div>
        <div class="reason-image">
            <img src="<?php echo get_template_directory_uri(); ?>/image/qualifedteam.png" alt="Квалифицированная команда">
        </div>
    </div>
</section>

<section class="reasons" id="services_id">
<h2 class="about_chop">
    Наши услуги:</span>
</h2>

</section>

<section class="services hidden">
    <ul class="service-list">
        <li>
            <img src="<?php echo get_template_directory_uri(); ?>/image/sekirsico.svg" alt="Иконка государственной охраны" class="service-icon">
            <span class="highlight">Охрана</span> государственных объектов
        </li>
        <li>
            <img src="<?php echo get_template_directory_uri(); ?>/image/seciroico2.svg" class="service-icon">
            <span class="highlight">Комплексная охрана</span> промышленных объектов
        </li>
        <li>
            <img src="<?php echo get_template_directory_uri(); ?>/image/sekirsico.svg" alt="Иконка офисной охраны" class="service-icon">
            <span class="highlight">Физическая охрана</span> офисов и торговых центров
        </li>
        <li>
            <img src="<?php echo get_template_directory_uri(); ?>/image/seciroico2.svg" alt="Иконка видеонаблюдения" class="service-icon">
            <span class="highlight">Монтаж и обслуживание</span> систем видеонаблюдения
        </li>
        <li>
            <img src="<?php echo get_template_directory_uri(); ?>/image/sekirsico.svg" alt="Иконка систем контроля" class="service-icon">
            <span class="highlight">Установка систем</span> контроля и управления доступом (СКУД)
        </li>
        <li>
            <img src="<?php echo get_template_directory_uri(); ?>/image/seciroico2.svg" alt="Иконка патрулирования" class="service-icon">
            <span class="highlight">Патрулирование и обеспечение безопасности</span> мероприятий
        </li>
        <li>
            <img src="<?php echo get_template_directory_uri(); ?>/image/sekirsico.svg" alt="Иконка консультаций" class="service-icon">
            <span class="highlight">Консультации</span> по вопросам безопасности
        </li>
    </ul>
    <div class="cta-buttons">
        <a href="https://wa.me/8(926)999-91-00" class="cta whatsapp" target="_blank">Связаться в WhatsApp</a>
        <a href="tel:+79269999900" class="cta call">Позвонить по телефону</a>
    </div>
</section>

<section class="reasons hidden">
    <h2 class="about_chop">
        Расчет стоимости осуществляется по стандартам ФКЦ РОС</span>
    </h2>
    <div class="cta-buttons">
        <a target="_blank" href="https://fkc-ros.ru/kalkulyator/" class="cta call sitehref">Перейти на сайт</a>
    </div>
    <iframe
            class="gosiframe"
            src="https://fkc-ros.ru/kalkulyator/"
            width="1200"
            height="600"
            style="border: none;border-radius: 30px;">
    </iframe>

    <style>
        /* Скрыть iframe на мобильных устройствах */
        @media screen and (max-width: 768px) {
            .gosiframe {
                display: none;
            }
        }
    </style>
</section>



<style>
    .sitehref {
        font-size: 46px;
    }
</style>


<section class="reasons hidden">
<h2 class="about_chop">
    Будем рады, если оставите отзыв!</span>
</h2>
</section>

<section class="reviews-section hidden">
    <div class="reviews-container">
        <div style="width:560px;height:800px;overflow:hidden;position:relative;">
            <iframe style="width:100%;height:100%;border:1px solid #e6e6e6;border-radius:8px;box-sizing:border-box"
                    src="https://yandex.ru/maps-reviews-widget/1217683996?comments"></iframe>
            <a href="https://yandex.ru/maps/org/chop_rung/1217683996/" target="_blank"
               style="box-sizing:border-box;text-decoration:none;color:#b3b3b3;font-size:10px;font-family:YS Text,sans-serif;padding:0 20px;position:absolute;bottom:8px;width:100%;text-align:center;left:0;overflow:hidden;text-overflow:ellipsis;display:block;max-height:14px;white-space:nowrap;padding:0 16px;box-sizing:border-box">
                ЧОП Рунг на карте Москвы — Яндекс Карты
            </a>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const hiddenElements = document.querySelectorAll('.hidden'); // Все скрытые элементы

        const observer = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('show'); // Добавляем класс "show", когда элемент в зоне видимости
                        observer.unobserve(entry.target); // Прекращаем отслеживание
                    }
                });
            },
            {
                threshold: 0.2, // Элемент считается видимым, если пересекает 20% зоны видимости
            }
        );

        hiddenElements.forEach(element => observer.observe(element)); // Наблюдаем за каждым скрытым элементом
    });
</script>





<?php get_footer(); ?>
