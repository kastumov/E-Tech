document.addEventListener('DOMContentLoaded', () => {
  var inputElement = document.getElementById('phone');
  var maskOptions = new IMask(inputElement, { // создаем объект параметров
    mask: '+{7} (000) 000-00-00', // задаем маску
    lazy: false //делает placeholder всегда видимым
  });
  inputElement.addEventListener('focus', function() {
    maskOptions.updateOptions({ lazy: true });
  }, true);
  inputElement.addEventListener('blur', function() {
    maskOptions.updateOptions({ lazy: true });
    if (!maskOptions.masked.rawInputValue) {
      maskOptions.value = '';
    }
  }, true);

  IMask(inputElement, maskOptions) // запускаем плагин с переданными параметрами
});