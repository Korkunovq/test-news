## Тестовое приложение: система комментариев к новостям и видео постам

Приложение реализовано на Laravel и предоставляет REST API для:
- создания/чтения новостей (`News`);
- создания/чтения видео постов (`VideoPost`);
- CRUD комментариев (`Comment`) к новостям, видео постам и другим комментариям;
- выдачи комментариев при чтении новости/видео поста с **курсорной пагинацией**.

---

## 1. Настройка окружения (`.env`)

1. Скопировать пример `.env`:

```bash
cp .env.example .env
```

2. Открыть `.env` и настроить подключение к БД, например:

```env
APP_NAME="Test News"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=test_news
DB_USERNAME=root
DB_PASSWORD=secret
```

3. Сгенерировать `APP_KEY`:

```bash
php artisan key:generate
```

Убедитесь, что указанная база данных создана в вашей СУБД.

---

## 2. Установка зависимостей

```bash
composer install
```

Node-зависимости для этого тестового API не обязательны, можно не устанавливать.

---

## 3. Миграции и сидеры

В проекте настроены таблицы:
- `users`
- `news`
- `video_posts`
- `comments` (полиморфные комментарии)

А также сидер `ContentSeeder`, который создаёт тестовые данные.

1. Выполнить миграции:

```bash
php artisan migrate
```

2. Заполнить базу тестовыми данными:

```bash
php artisan db:seed
```

Будут созданы:
- несколько пользователей;
- несколько новостей и видео постов;
- комментарии к ним и ответы на комментарии.

---

## 4. Запуск приложения

Локальный HTTP-сервер Laravel:

```bash
php artisan serve
```

По умолчанию API будет доступно по адресу: `http://127.0.0.1:8000`.

---

## 5. Структура основных эндпоинтов API

Все эндпоинты находятся под префиксом `api` (определены в `routes/web.php`).

### 5.1. Новости (`News`)

- **GET** `http://127.0.0.1:8000/api/news`  
  Список новостей (обычная пагинация Laravel).

- **POST** `http://127.0.0.1:8000/api/news`  
  Создать новость.

  Пример (curl):

  ```bash
  curl -X POST http://127.0.0.1:8000/api/news \
    -H "Content-Type: application/json" \
    -d '{
      "title": "Первая новость",
      "description": "Описание новости"
    }'
  ```

- **GET** `http://127.0.0.1:8000/api/news/{id}`  
  Получить новость и **комментарии с курсорной пагинацией**.

  Параметры query:
  - `per_page` (опционально, по умолчанию `10`);
  - `cursor` (опционально, курсор следующей/предыдущей “страницы”).

  Пример:

  ```bash
  curl "http://127.0.0.1:8000/api/news/1?per_page=5"
  ```

  В ответе поле `comments_pagination` содержит:
  - `next_cursor`
  - `prev_cursor`

  Чтобы получить следующую “страницу” комментариев:

  ```bash
  curl "http://127.0.0.1:8000/api/news/1?per_page=5&cursor=...значение_next_cursor..."
  ```

- **PUT** `http://127.0.0.1:8000/api/news/{id}`  
  Обновить новость.

- **DELETE** `http://127.0.0.1:8000/api/news/{id}`  
  Удалить новость.

- **POST** `http://127.0.0.1:8000/api/news/{id}/comments`  
  Создать комментарий к новости.

  Тело запроса:

  ```json
  {
    "user_id": 1,
    "body": "Комментарий к новости"
  }
  ```

---

### 5.2. Видео посты (`VideoPost`)

- **GET** `http://127.0.0.1:8000/api/video-posts`
- **POST** `http://127.0.0.1:8000/api/video-posts`
- **GET** `http://127.0.0.1:8000/api/video-posts/{id}`
- **PUT** `http://127.0.0.1:8000/api/video-posts/{id}`
- **DELETE** `http://127.0.0.1:8000/api/video-posts/{id}`
- **POST** `http://127.0.0.1:8000/api/video-posts/{id}/comments`

Примеры аналогичны эндпоинтам для `news`.  
При `GET /api/video-posts/{id}` также возвращаются комментарии с курсорной пагинацией.

Пример создания комментария к видео посту:

```bash
curl -X POST http://127.0.0.1:8000/api/video-posts/1/comments \
  -H "Content-Type: application/json" \
  -d '{
    "user_id": 1,
    "body": "Комментарий к видео"
  }'
```

---

### 5.3. Комментарии (`Comment`) – общий CRUD

#### Создать комментарий к новости/видео посту/комментарию

- **POST** `http://127.0.0.1:8000/api/comments`

Тело запроса:

```json
{
  "user_id": 1,
  "body": "Текст комментария",
  "commentable_type": "news",        // или "video_post" или "comment"
  "commentable_id": 1                // ID сущности (новости/видео/коммента)
}
```

Пример curl:

```bash
curl -X POST http://127.0.0.1:8000/api/comments \
  -H "Content-Type: application/json" \
  -d '{
    "user_id": 1,
    "body": "Ответ на комментарий",
    "commentable_type": "comment",
    "commentable_id": 5
  }'
```

#### Получить комментарий и его ответы

- **GET** `http://127.0.0.1:8000/api/comments/{id}`

Возвращает комментарий с автором и его непосредственными ответами (`replies`).

#### Обновить комментарий

- **PUT** `http://127.0.0.1:8000/api/comments/{id}`

Тело:

```json
{
  "body": "Обновлённый текст комментария"
}
```

#### Удалить комментарий

- **DELETE** `http://127.0.0.1:8000/api/comments/{id}`

---




