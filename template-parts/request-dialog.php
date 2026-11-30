<dialog class="request-dialog" id="request-dialog" aria-labelledby="request-title">
    <button class="dialog-close" type="button" aria-label="Закрыть">×</button>
    <form class="lead-form" data-lead-form data-kind="callback" method="post">
      <h2 id="request-title">Обратный звонок</h2>
      <p class="request-service" hidden></p>
      <input type="hidden" name="topic">
      <div hidden><input type="text" name="company_website" tabindex="-1" autocomplete="off"></div>
      <label class="dialog-field">Ваше имя<input type="text" name="name" required autocomplete="name" maxlength="100"></label>
      <label class="dialog-field">Номер телефона<input type="tel" name="phone" required autocomplete="tel" maxlength="26"></label>
      <label class="dialog-field">Электронная почта (необязательно)<input type="email" name="email" autocomplete="email" maxlength="254"></label>
      <div class="consent"><input id="request-consent" type="checkbox" name="consent" value="1" required><span><label for="request-consent">Согласие на обработку персональных данных</label><br><a class="consent-policy" href="#privacy-dialog" data-privacy aria-haspopup="dialog" aria-controls="privacy-dialog">Политика конфиденциальности</a></span></div>
      <button class="button dialog-submit" type="submit" disabled>Отправить заявку</button>
      <p class="form-status" aria-live="polite" role="status"></p>
    </form>
  </dialog>
