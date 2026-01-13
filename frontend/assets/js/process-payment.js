document.getElementById('payment-form').addEventListener('submit', function (e){
  e.preventDefault()

  const formData = new FormData(this)

  const data = Object.fromEntries(formData)

  fetch('/payment-service/process-payment',{
    method: 'POST',
    headers: {
      'Content-Type': 'application/json'
    },
    body: JSON.stringify(data)
  })
    .then(response => response.json())
    .then(data => {
      if (data.returnUrl && data.status === 'pending') {
        window.location.href = data.returnUrl;
      } else {
        document.getElementById('response').innerHTML =
          'Ошибка: не удалось получить ссылку для оплаты';
      }
    })
    .catch(error => {
      console.error('Error:', error);
      document.getElementById('response').innerHTML = 'Произошла ошибка';
    });

})
