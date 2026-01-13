
const urlParams = new URLSearchParams(window.location.search)

const token = urlParams.get('token')

if(!token){
  showError('Токен оплаты не найден в URL');
}else {
  checkPaymentStatus(token)
}
function checkPaymentStatus(token){
  fetch('/payment-service/result',{
    method: 'POST',
    headers: {
      'Content-Type': 'application/json'
    },
    body: JSON.stringify({
      'returnToken': token
    })
  })
    .then(response => {
      if(!response.ok){
        new Error('Ошибка сети')
      }
      return response.json()
    })
    .then(data => {
      displayPaymentResult(data)
    })
    .catch(error => {
      console.error('Error:', error);
      showError('Произошла ошибка при проверке статуса оплаты');
    });
}



function displayPaymentResult(data) {
  const container = document.getElementById('payment-result')

  if (data.status === 'succeeded') {
    container.innerHTML = `
            <div class="alert alert-success">
                <h4>✅ Оплата прошла успешно!</h4>
                <p>Спасибо за ваш платеж. Образцы документов отправлены на email: <strong>${data.email}</strong></p>
                <p>Номер вашего платежа: <code>${data.returnToken}</code></p>
                <p>ВНИМАНИЕ! Очень часто письмо уходит в СПАМ. Проверяйте, пожалуйста. </p>
            </div>
            <div class="payment-actions">
                <a href="/" class="btn btn-primary">Вернуться на главную</a>
            </div>
        `;
  } else if (data.status === 'pending') {
    container.innerHTML = `
            <div class="alert alert-warning">
                <h4>⏳ Платеж обрабатывается</h4>
                <p>Ваш платеж находится в обработке. Это может занять несколько минут.</p>
                <p>После обработки платежа, образцы документов будут направлены на email: <strong>${data.email}</strong></p>
            </div>
            <div class="payment-actions">
                <button onclick="checkPaymentStatus('${data.returnToken}')" class="btn btn-primary">
                    Проверить статус
                </button>
                <a href="/" class="btn btn-secondary">Вернуться на главную</a>
            </div>
        `;
  } else if (data.status === 'cancelled') {
    container.innerHTML = `
            <div class="alert alert-danger">
                <h4>❌ Платеж не прошел</h4>
                <p>К сожалению, ваш платеж не был завершен успешно.</p>
                <p>Причина: ${getStatusMessage(data.status)}</p>
            </div>
            <div class="payment-actions">
                <a href="/" class="btn btn-secondary">Вернуться на главную</a>
            </div>
        `;
  } else {
    showError('Неизвестный статус платежа');
  }
}
function showError(message)
{
  const container = document.getElementById('payment-result');

  container.innerHTML = `
        <div class="alert alert-danger">
            <h4>❌ Ошибка</h4>
            <p>${message}</p>
        </div>
        <div class="payment-actions">
            <a href="https://t.me/flaaim" target="_blank" class="btn btn-secondary">Написать мне</a>
            <a href="/" class="btn btn-secondary">На главную</a>
        </div>
    `;
}

function getStatusMessage(status) {
  const messages = {
    'succeeded': 'Успешно',
    'pending': 'В обработке',
    'canceled': 'Отменен',
  };
  return messages[status] || 'Неизвестный статус';
}
