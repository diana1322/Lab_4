<html>
  <head>
    <meta charset="UTF-8">
    <title>Задание 4</title>
    <style>
      /* Стиль для подсветки ошибок (требование преподавателя) */
      .error {
        border: 2px solid red;
        background-color: #ffdddd;
      }
      #messages {
        background-color: #f8f9fa;
        border: 1px solid #ccc;
        padding: 10px;
        margin-bottom: 20px;
      }
    </style>
  </head>
  <body>

<?php
// Вывод сообщений об успехе или ошибках
if (!empty($messages)) {
  print('<div id="messages">');
  foreach ($messages as $message) {
    print($message . '<br>');
  }
  print('</div>');
}
?>

    <form action="index.php" method="POST">
      <label>
        ФИО:<br>
        <!-- Если есть ошибка, добавляем класс error. Значение берем из $values -->
        <input type="text" name="fio" 
               class="<?php if ($errors['fio']) {print 'error';} ?>" 
               value="<?php print htmlspecialchars($values['fio']); ?>" />
      </label><br><br>

      <label>
        Телефон:<br>
        <input type="tel" name="tel" 
               class="<?php if ($errors['tel']) {print 'error';} ?>" 
               value="<?php print htmlspecialchars($values['tel']); ?>" />
      </label><br><br>

      <label>
        E-mail:<br>
        <input type="email" name="email" 
               class="<?php if ($errors['email']) {print 'error';} ?>" 
               value="<?php print htmlspecialchars($values['email']); ?>" />
      </label><br><br>

      <label>
        Дата рождения:<br>
        <input type="date" name="date" 
               class="<?php if ($errors['date']) {print 'error';} ?>" 
               value="<?php print htmlspecialchars($values['date']); ?>" />
      </label><br><br>

      <label>Пол:</label><br>
      <div class="<?php if ($errors['gender']) {print 'error';} ?>">
        <label><input type="radio" name="gender" value="M" <?php if ($values['gender'] == 'M') {print 'checked';} ?>> Мужской</label>
        <label><input type="radio" name="gender" value="F" <?php if ($values['gender'] == 'F') {print 'checked';} ?>> Женский</label>
      </div><br>

      <label>
        Любимый язык программирования:<br>
        <select name="languages[]" multiple="multiple" class="<?php if ($errors['languages']) {print 'error';} ?>">
          <!-- Проверяем, есть ли язык в массиве сохраненных значений -->
          <option value="1" <?php if (in_array('1', $values['languages'])) {print 'selected';} ?>>Pascal</option>
          <option value="2" <?php if (in_array('2', $values['languages'])) {print 'selected';} ?>>C</option>
          <option value="3" <?php if (in_array('3', $values['languages'])) {print 'selected';} ?>>C++</option>
          <option value="4" <?php if (in_array('4', $values['languages'])) {print 'selected';} ?>>JavaScript</option>
          <option value="5" <?php if (in_array('5', $values['languages'])) {print 'selected';} ?>>PHP</option>
          <option value="6" <?php if (in_array('6', $values['languages'])) {print 'selected';} ?>>Python</option>
          <option value="7" <?php if (in_array('7', $values['languages'])) {print 'selected';} ?>>Java</option>
          <option value="8" <?php if (in_array('8', $values['languages'])) {print 'selected';} ?>>Haskell</option>
          <option value="9" <?php if (in_array('9', $values['languages'])) {print 'selected';} ?>>Clojure</option>
          <option value="10" <?php if (in_array('10', $values['languages'])) {print 'selected';} ?>>Prolog</option>
          <option value="11" <?php if (in_array('11', $values['languages'])) {print 'selected';} ?>>Scala</option>
          <option value="12" <?php if (in_array('12', $values['languages'])) {print 'selected';} ?>>Go</option>
        </select>
      </label><br><br>

      <label>
        Биография:<br>
        <textarea name="bio" class="<?php if ($errors['bio']) {print 'error';} ?>"><?php print htmlspecialchars($values['bio']); ?></textarea>
      </label><br><br>

      <div class="<?php if ($errors['agree']) {print 'error';} ?>">
        <label>
          <input type="checkbox" name="agree" value="1" <?php if ($values['agree'] == '1') {print 'checked';} ?>>
          С контрактом ознакомлен (а)
        </label>
      </div><br>

      <input type="submit" value="Сохранить" />
    </form>
  </body>
</html>