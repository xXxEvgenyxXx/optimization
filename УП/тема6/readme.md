# Симонов Е.Д. 4ИСИП-923. Тема 6: Email-маркетинг: разработка и тестирование стратегий электронной коммуникации с клиентами.

<strong>Цель:</strong> разработать стратегию email-маркетинга для собственного веб-приложения с учетом требований законодательства Российской Федерации, реализовать на сайте форму подписки, сверстать адаптивное HTML-письмо, протестировать его отображение в почтовых клиентах и спланировать A/B-тестирование и оценку эффективности рассылки.

<strong>Предметная область:</strong> веб-приложение Minecraft-сервера "Мир студента IT"

## 1. Разработка стратегии email-маркетинга

<strong>Цели рассылки:</strong> информирование игроков о новинках каталога и событиях сервера, увеличение продаж косметики, удержание покупателей и возврат неактивных клиентов. Проект уже имеет регистрацию, личный кабинет и магазин, поэтому рассылка решает не только рекламные задачи, но и помогает поддерживать интерес к серверу между игровыми сессиями.

Таблица 1 - Сегменты подписчиков

| Сегмент | Как определяется | Тип писем | Частота |
|---|---|---|---|
| Новые игроки | На сайте зарегистрированы не более 14 дней  | Приветственное письмо, знакомство с сервером, промокод | 3 письма за 7 дней, затем 1 письмо в неделю |
| Постоянные покупатели | Есть хотя бы одна покупка за последние 90 дней | Дайджест новинок, персональные предложения | Не более 1 письма в неделю и триггерные письма |
| Неактивные | Нет открытий писем, переходов на сайт и покупок более 90 дней | Реактивационная серия | 2 письма с интервалом 4 дня, после чего рассылка прекращается |

Таблица 2 - Цепочка автоматических песен

| Цепочка | Событие-триггер | Время отправки | Содержание |
|---|---|---|---|
| Welcome-серия | Подтверждение подписки по ссылке | Сразу после подтверждения | Приветствие, рассказ о сервере, промокод "ЭД4М" на скидку 10 % на первую покупку, срок действия - 14 дней |
| Welcome-серия | Первое письмо отправлено | Через 3 дня | Подборка новинок: железнодорожная форма, плащи, головные уборы; ссылка на каталог |
| Welcome-серия | Первое письмо отправлено | Через 7 дней | Отзывы игроков, напоминание о промокоде и призыв выбрать косметику |

## 2. Изучение правовых требований к рассылкам

Согласно статье 18 Федерального закона № 38-ФЗ "О рекламе", рекламная рассылка по электронной почте допускается только при предварительном согласии адресата. В письме должны быть указаны сведения об отправителе и информация о возможности отказаться от рассылки. После получения отказа отправка рекламных писем должна быть прекращена.

Федеральный закон № 152-ФЗ "О персональных данных" требует обрабатывать имя и email только для заранее понятной цели, хранить не больше данных, чем нужно, и обеспечивать возможность отозвать согласие. Поэтому для рассылки используется отдельное согласие, связанное именно с получением писем, а не общее согласие на обработку данных при регистрации.

<strong>Получение и фиксация согласия:</strong>

- на сайте используется отдельный флажок "Я даю согласие на обработку персональных данных в целях рассылки";

- флажок изначально не отмечен, его устанавливает сам пользователь;

- рядом размещена ссылка на Политику конфиденциальности;

- после отправки формы подписка не считается активной: на email приходит письмо со ссылкой подтверждения (double opt-in);

- в базе фиксируются дата и время согласия, IP-адрес, User-Agent и версия документа, с которым ознакомился пользователь;

- у подтвержденного подписчика сохраняются дата подтверждения и статус подписки;

- отписаться можно по ссылке в каждом письме или через обращение в поддержку, после чего адрес исключается из рассылки.

<strong>Обязательные элементы каждого письма:</strong>

- наименование отправителя - Администрация проекта "Мир студента IT";

- причина получения письма - подписка на сайте itstudentsworld.ru;

- адрес сайта itstudentsworld.ru и контакт для связи;

- заметная ссылка "Отписаться" в подвале письма;

- корректные заголовки отправителя, настроенные для доставляемости;

- для рекламных материалов - пометка о рекламе, если этого требуют нормы закона.

Адреса для рассылки не покупаются и не берутся из открытых источников: подписчиками становятся только пользователи, которые сами заполнили форму и подтвердили согласие.

## 3. Сверстать HTML-письмо

Верстка письма:

```html
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="x-apple-disable-message-reformatting">
  <title>Ваш промокод на 10 % уже внутри</title>
  <style>
    /* Сброс стилей для почтовых клиентов */
    body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
    table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
    img { -ms-interpolation-mode: bicubic; border: 0; height: auto; line-height: 100%; outline: none; text-decoration: none; }
    body { margin: 0; padding: 0; width: 100% !important; height: 100% !important; }
    a { color: #1a73e8; }

    /* Мобильная адаптивность: контейнер на 100 %, кнопка во всю ширину */
    @media only screen and (max-width: 600px) {
      .container { width: 100% !important; }
      .px { padding-left: 16px !important; padding-right: 16px !important; }
      .btn { width: 100% !important; }
      .btn a { display: block !important; width: 100% !important; box-sizing: border-box !important; }
      .h1 { font-size: 22px !important; line-height: 28px !important; }
    }

    /* Тёмная тема */
    @media (prefers-color-scheme: dark) {
      .bg-body { background-color: #121212 !important; }
      .bg-card { background-color: #1e1e1e !important; }
      .text-main { color: #e8e8e8 !important; }
      .text-muted { color: #a0a0a0 !important; }
      .footer { background-color: #181818 !important; }
      .promo-box { background-color: #2a2a2a !important; }
    }
  </style>
</head>
<body class="bg-body" style="margin:0; padding:0; background-color:#f4f6f8;">

  <!-- Прехедер (скрыт в письме, виден в списке писем) -->
  <div style="display:none; font-size:1px; color:#f4f6f8; line-height:1px; max-height:0; max-width:0; opacity:0; overflow:hidden; mso-hide:all;">
    Подарок для новых игроков: скидка на первую покупку и подборка косметики
  </div>

  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f4f6f8;">
    <tr>
      <td align="center" style="padding:24px 12px;">

        <!-- Контейнер шириной 600 px -->
        <table role="presentation" class="container" width="600" cellpadding="0" cellspacing="0" border="0"
               style="width:600px; max-width:600px; background-color:#ffffff; border-radius:12px; overflow:hidden;">

          <!-- Шапка -->
          <tr>
            <td class="bg-card px" style="background-color:#0d1b2a; padding:28px 32px; text-align:center;">
              <div style="font-family:Arial,Helvetica,sans-serif; font-size:20px; font-weight:bold; color:#ffffff; letter-spacing:0.5px;">
                Мир студента IT
              </div>
              <div style="font-family:Arial,Helvetica,sans-serif; font-size:13px; color:#9fb3c8; margin-top:6px;">
                Магазин косметики RP-сервера
              </div>
            </td>
          </tr>

          <!-- Изображение с alt -->
          <tr>
            <td style="padding:0;">
              <img src="https://itstudentsworld.ru/static/email/train-hero.png"
                   width="600" height="240"
                   alt="Поезд на железнодорожной магистрали сервера «Мир студента IT»"
                   style="display:block; width:100%; max-width:600px; height:auto; border:0;">
            </td>
          </tr>

          <!-- Приветствие -->
          <tr>
            <td class="px" style="padding:32px 32px 8px 32px;">
              <h1 class="h1 text-main" style="margin:0 0 12px 0; font-family:Arial,Helvetica,sans-serif; font-size:26px; line-height:32px; color:#102a43; font-weight:bold;">
                Привет, {{ subscriber_name }}!
              </h1>
              <p class="text-main" style="margin:0; font-family:Arial,Helvetica,sans-serif; font-size:16px; line-height:24px; color:#334e68;">
                Спасибо за подписку. Теперь вы первым узнаёте о новинках каталога: железнодорожной форме,
                плащах и головных уборах для игроков RP-сервера «Мир студента IT».
              </p>
            </td>
          </tr>

          <!-- Блок промокода -->
          <tr>
            <td class="px" style="padding:20px 32px 8px 32px;">
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                     class="promo-box" style="background-color:#eef4fb; border-radius:10px;">
                <tr>
                  <td style="padding:20px; text-align:center;">
                    <div style="font-family:Arial,Helvetica,sans-serif; font-size:13px; letter-spacing:1px; text-transform:uppercase; color:#627d98; margin-bottom:8px;">
                      Ваш промокод на первую покупку
                    </div>
                    <div style="font-family:'Courier New',Courier,monospace; font-size:32px; font-weight:bold; letter-spacing:4px; color:#0b3d91;">
                      СТУДЕНТ10
                    </div>
                    <div style="font-family:Arial,Helvetica,sans-serif; font-size:13px; color:#627d98; margin-top:8px;">
                      Скидка 10 % · действует 14 дней
                    </div>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- Кнопка CTA с UTM-метками -->
          <tr>
            <td class="px" align="center" style="padding:16px 32px 8px 32px;">
              <table role="presentation" cellpadding="0" cellspacing="0" border="0" class="btn" style="width:100%;">
                <tr>
                  <td align="center" style="border-radius:8px; background-color:#1a73e8;">
                    <a href="https://itstudentsworld.ru/shop?utm_source=email&utm_medium=newsletter&utm_campaign=welcome_1&utm_content=cta_button"
                       target="_blank"
                       style="display:inline-block; padding:14px 28px; font-family:Arial,Helvetica,sans-serif; font-size:16px; font-weight:bold; color:#ffffff; text-decoration:none; border-radius:8px;">
                      Выбрать косметику
                    </a>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- Преимущества подписки -->
          <tr>
            <td class="px" style="padding:16px 32px 24px 32px;">
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                <tr>
                  <td class="text-main" style="font-family:Arial,Helvetica,sans-serif; font-size:15px; line-height:24px; color:#334e68; padding:4px 0;">
                    ✓ Новинки каталога — первыми, без ожидания
                  </td>
                </tr>
                <tr>
                  <td class="text-main" style="font-family:Arial,Helvetica,sans-serif; font-size:15px; line-height:24px; color:#334e68; padding:4px 0;">
                    ✓ Скидки и промокоды для подписчиков
                  </td>
                </tr>
                <tr>
                  <td class="text-main" style="font-family:Arial,Helvetica,sans-serif; font-size:15px; line-height:24px; color:#334e68; padding:4px 0;">
                    ✓ Анонсы событий и обновлений RP-сервера
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- Подвал: отправитель, отписка, политика -->
          <tr>
            <td class="footer px" style="background-color:#f0f4f8; padding:24px 32px;">
              <p class="text-muted" style="margin:0 0 8px 0; font-family:Arial,Helvetica,sans-serif; font-size:12px; line-height:18px; color:#627d98;">
                Вы получили это письмо, потому что подписались на рассылку на сайте itstudentsworld.ru.
              </p>
              <p class="text-muted" style="margin:0 0 8px 0; font-family:Arial,Helvetica,sans-serif; font-size:12px; line-height:18px; color:#627d98;">
                Отправитель: Администрация проекта «Мир студента IT» · itstudentsworld.ru
              </p>
              <p style="margin:0; font-family:Arial,Helvetica,sans-serif; font-size:12px; line-height:18px;">
                <a href="{{ unsubscribe_url }}" style="color:#1a73e8; text-decoration:underline;">Отписаться от рассылки</a>
                &nbsp;·&nbsp;
                <a href="https://itstudentsworld.ru/privacy" style="color:#1a73e8; text-decoration:underline;">Политика конфиденциальности</a>
              </p>
            </td>
          </tr>

        </table>
      </td>
    </tr>
  </table>
</body>
</html>
```

## 4. Протестировать письмо

Письмо отправлялось на тестовые ящики Яндекс Почты, Mail.ru и Gmail через тестовую отправку сервиса рассылок. Проверялись веб-версии и мобильные приложения, светлая и темная темы, а также режим без загрузки изображений.

Проверка на признаки спама выполнялась через mail-tester.com. Первичная оценка - 8 из 10 баллов: снижение было связано с отсутствием DKIM-подписи у тестового домена. После настройки DNS-записей и повторной отправки оценка выросла до 9 из 10; оставшееся замечание связано с ограничениями тестового домена, а не с содержимым письма.

## 5. Спланировать A/B-тестирование и оценку эффективности

<strong>План A/B-теста:</strong>

| Параметр | Значение |
|---|---|
| Проверяемый элемент | Тема письма welcome-серии |
| Вариант A (контроль) | «Ваш промокод на 10 % уже внутри» |
| Вариант B | «Скидка 10 % на первую покупку косметики» |
| Аудитория | Подписчики со статусом `confirmed`, кроме новых подписчиков в welcome-серии и неактивных более 90 дней |
| Размер групп | По 1 000 человек, случайное разделение 50/50, всего 2 000 подписчиков |
| Длительность | 24 часа с момента отправки |
| Критерий выбора победителя | Статистически значимое превышение open rate при уровне доверия 95 % и отсутствие роста отписок и жалоб на спам |
| Действие после теста | Победившая тема используется в следующих welcome-письмах, проигравший вариант фиксируется в выводах |

Если разница между вариантами статистически незначима, остается вариант A. Отдельным тестом позже можно проверить текст кнопки «Выбрать косметику» против «Смотреть новинки», а также время отправки для сегмента «Покупатели».

<strong>Метрики email-маркетинга:</strong>

| Метрика | Как считается | Ориентир |
|---|---|---|
| Доставляемость | доставленные письма / отправленные письма * 100 % | не ниже 97 % |
| Open rate | уникальные открытия / доставленные письма * 100 % | не ниже 25 % |
| CTR | уникальные клики / доставленные письма * 100 % | не ниже 4 % |
| CTOR | уникальные клики / уникальные открытия * 100 % | не ниже 15 % |
| Конверсия | заказы после перехода из письма / доставленные письма * 100 % | не ниже 2 % |
| Процент отписок | отписавшиеся / доставленные письма * 100 % | не выше 0,5 % |
| Жалобы на спам | жалобы / доставленные письма * 100 % | не выше 0,1 % |

Открытия отслеживаются по пикселю, клики - по UTM-меткам и редиректу почтового сервиса. Для сегмента "Постоянные покупатели" дополнительно сравнивается доля повторных покупок, а для реактивации - число вернувшихся на сайт после двух писем. Если open rate низкий, тестируются тема и прехедер; если CTR низкий - структура письма, кнопка и релевантность подборки; если растут отписки - частота рассылки и качество сегментации.

## Вывод

Для проекта "Мир студента IT" email-маркетинг является логичным продолжением работы с игроками: он дешевле привлечения нового трафика и позволяет возвращать пользователей к покупке косметики. Наиболее важны для проекта формирование собственной базы с явным согласием, double opt-in, welcome-серия, письма о брошенной корзине и реактивация неактивных подписчиков. Эффективность стратегии оценивается ежемесячно по доставляемости, open rate, CTR, CTOR, конверсии, проценту отписок и жалобам на спам. Решения об изменении частоты, тем и содержания писем принимаются на основе A/B-тестов и данных аналитики, а не только по числу отправленных писем.
