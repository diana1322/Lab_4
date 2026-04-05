<?php
header('Content-Type: text/html; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
  $messages = array();

  // Выдаем сообщение об успешном сохранении.
  if (!empty($_COOKIE['save'])) {
    setcookie('save', '', 100000); // Удаляем куку
    $messages[] = '<div id="messages" style="color: green; font-weight: bold; padding: 10px; border: 1px solid green; background: #e0ffe0; margin-bottom: 20px;">Спасибо, результаты сохранены.</div>';
  }

  // Складываем признак ошибок в массив.
  $errors = array();
  $errors['fio'] = !empty($_COOKIE['fio_error']);
  $errors['tel'] = !empty($_COOKIE['tel_error']);
  $errors['email'] = !empty($_COOKIE['email_error']);
  $errors['date'] = !empty($_COOKIE['date_error']);
  $errors['gender'] = !empty($_COOKIE['gender_error']);
  $errors['languages'] = !empty($_COOKIE['languages_error']);
  $errors['bio'] = !empty($_COOKIE['bio_error']);
  $errors['agree'] = !empty($_COOKIE['agree_error']);

  // Выдаем сообщения об ошибках.
  if ($errors['fio']) {
    setcookie('fio_error', '', 100000);
    $messages[] = '<div class="error">Ошибка: ФИО должно содержать только буквы и пробелы (до 150 символов).</div>';
  }
  if ($errors['tel']) {
    setcookie('tel_error', '', 100000);
    $messages[] = '<div class="error">Ошибка: Телефон должен содержать только цифры и знак + (от 10 до 15 символов).</div>';
  }
  if ($errors['email']) {
    setcookie('email_error', '', 100000);
    $messages[] = '<div class="error">Ошибка: Некорректный формат E-mail. Допустимы латинские буквы, цифры, @ и точка.</div>';
  }
  if ($errors['date']) {
    setcookie('date_error', '', 100000);
    $messages[] = '<div class="error">Ошибка: Укажите дату рождения.</div>';
  }
  if ($errors['gender']) {
    setcookie('gender_error', '', 100000);
    $messages[] = '<div class="error">Ошибка: Выберите пол.</div>';
  }
  if ($errors['languages']) {
    setcookie('languages_error', '', 100000);
    $messages[] = '<div class="error">Ошибка: Выберите хотя бы один язык программирования.</div>';
  }
  if ($errors['bio']) {
    setcookie('bio_error', '', 100000);
    $messages[] = '<div class="error">Ошибка: Заполните биографию.</div>';
  }
  if ($errors['agree']) {
    setcookie('agree_error', '', 100000);
    $messages[] = '<div class="error">Ошибка: Необходимо ознакомиться с контрактом.</div>';
  }

  // Складываем предыдущие значения полей в массив
  $values = array();
  $values['fio'] = empty($_COOKIE['fio_value']) ? '' : $_COOKIE['fio_value'];
  $values['tel'] = empty($_COOKIE['tel_value']) ? '' : $_COOKIE['tel_value'];
  $values['email'] = empty($_COOKIE['email_value']) ? '' : $_COOKIE['email_value'];
  $values['date'] = empty($_COOKIE['date_value']) ? '' : $_COOKIE['date_value'];
  $values['gender'] = empty($_COOKIE['gender_value']) ? '' : $_COOKIE['gender_value'];
  $values['bio'] = empty($_COOKIE['bio_value']) ? '' : $_COOKIE['bio_value'];
  $values['agree'] = empty($_COOKIE['agree_value']) ? '' : $_COOKIE['agree_value'];
  
  // Раскодируем массив языков из JSON
  $values['languages'] = empty($_COOKIE['languages_value']) ? array() : json_decode($_COOKIE['languages_value'], true);

  // Подключаем верстку (убедитесь, что файл form.php лежит в той же папке)
  include('form.php');
}
// ===============================================
// ОБРАБОТКА POST ЗАПРОСА
// ===============================================
else {
  $errors = FALSE;

  // 1. Валидация ФИО
  if (empty($_POST['fio']) || !preg_match('/^[a-zA-Zа-яА-ЯёЁ\s]{1,150}$/u', $_POST['fio'])) {
    setcookie('fio_error', '1', time() + 24 * 60 * 60);
    $errors = TRUE;
  }
  setcookie('fio_value', $_POST['fio'], time() + 30 * 24 * 60 * 60);

  // 2. Валидация телефона
  if (empty($_POST['tel']) || !preg_match('/^\+?\d{10,15}$/', $_POST['tel'])) {
    setcookie('tel_error', '1', time() + 24 * 60 * 60);
    $errors = TRUE;
  }
  setcookie('tel_value', $_POST['tel'], time() + 30 * 24 * 60 * 60);

  // 3. Валидация E-mail
  if (empty($_POST['email']) || !preg_match('/^[\w\.-]+@[\w\.-]+\.\w+$/', $_POST['email'])) {
    setcookie('email_error', '1', time() + 24 * 60 * 60);
    $errors = TRUE;
  }
  setcookie('email_value', $_POST['email'], time() + 30 * 24 * 60 * 60);

  // 4. Валидация даты
  if (empty($_POST['date'])) {
    setcookie('date_error', '1', time() + 24 * 60 * 60);
    $errors = TRUE;
  }
  setcookie('date_value', $_POST['date'], time() + 30 * 24 * 60 * 60);

  // 5. Валидация пола
  if (empty($_POST['gender']) || !in_array($_POST['gender'], ['M', 'F'])) {
    setcookie('gender_error', '1', time() + 24 * 60 * 60);
    $errors = TRUE;
  }
  setcookie('gender_value', $_POST['gender'] ?? '', time() + 30 * 24 * 60 * 60);

  // 6. Валидация языков программирования
  if (empty($_POST['languages']) || !is_array($_POST['languages'])) {
    setcookie('languages_error', '1', time() + 24 * 60 * 60);
    $errors = TRUE;
    setcookie('languages_value', json_encode([]), time() + 30 * 24 * 60 * 60);
  } else {
    setcookie('languages_value', json_encode($_POST['languages']), time() + 30 * 24 * 60 * 60);
  }

  // 7. Валидация биографии
  if (empty($_POST['bio'])) {
    setcookie('bio_error', '1', time() + 24 * 60 * 60);
    $errors = TRUE;
  }
  setcookie('bio_value', $_POST['bio'], time() + 30 * 24 * 60 * 60);

  // 8. Валидация чекбокса
  if (empty($_POST['agree'])) {
    setcookie('agree_error', '1', time() + 24 * 60 * 60);
    $errors = TRUE;
  }
  setcookie('agree_value', $_POST['agree'] ?? '', time() + 30 * 24 * 60 * 60);

  // Если есть хотя бы одна ошибка, перезагружаем страницу (GET запрос)
  if ($errors) {
    header('Location: index.php');
    exit();
  }
  else {
    // Если ошибок нет, удаляем куки с ошибками
    setcookie('fio_error', '', 100000);
    setcookie('tel_error', '', 100000);
    setcookie('email_error', '', 100000);
    setcookie('date_error', '', 100000);
    setcookie('gender_error', '', 100000);
    setcookie('languages_error', '', 100000);
    setcookie('bio_error', '', 100000);
    setcookie('agree_error', '', 100000);

    // Сохраняем значения на 1 год
    $one_year = time() + 365 * 24 * 60 * 60;
    setcookie('fio_value', $_POST['fio'], $one_year);
    setcookie('tel_value', $_POST['tel'], $one_year);
    setcookie('email_value', $_POST['email'], $one_year);
    setcookie('date_value', $_POST['date'], $one_year);
    setcookie('gender_value', $_POST['gender'], $one_year);
    setcookie('languages_value', json_encode($_POST['languages']), $one_year);
    setcookie('bio_value', $_POST['bio'], $one_year);
    setcookie('agree_value', $_POST['agree'], $one_year);
  }

  // ==============================================
  // СОХРАНЕНИЕ В БАЗУ ДАННЫХ
  // ==============================================
  $db_user = 'u82363'; 
  $db_pass = '3516115';
  $db_name = 'u82363';

  try {
      $db = new PDO("mysql:host=localhost;dbname=$db_name", $db_user, $db_pass,
          [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

      // Таблица application (столбцы: fio, phone, email, bdate, gender, bio, contract)
      $stmt = $db->prepare("INSERT INTO application (fio, phone, email, bdate, gender, bio, contract) 
                            VALUES (:fio, :phone, :email, :bdate, :gender, :bio, :contract)");
      
      $stmt->execute([
          ':fio'      => $_POST['fio'],
          ':phone'    => $_POST['tel'],
          ':email'    => $_POST['email'],
          ':bdate'    => $_POST['date'],
          ':gender'   => $_POST['gender'],
          ':bio'      => $_POST['bio'],
          ':contract' => $_POST['agree']
      ]);

      // Получаем ID новой заявки
      $application_id = $db->lastInsertId();

      // Таблица application_languages (столбцы: app_id, lang_id)
      $stmt_lang = $db->prepare("INSERT INTO application_languages (app_id, lang_id) VALUES (:app_id, :lang_id)");
      
      foreach ($_POST['languages'] as $lang_id) {
          $stmt_lang->execute([
              ':app_id'  => $application_id,
              ':lang_id' => $lang_id
          ]);
      }
      
  } catch (PDOException $e) {
      print('Ошибка при работе с БД: ' . $e->getMessage());
      exit();
  }

  // Устанавливаем признак успешного сохранения
  setcookie('save', '1');

  // Перенаправление на GET-запрос для сброса формы и отображения сообщения
  header('Location: index.php');
  exit();
}