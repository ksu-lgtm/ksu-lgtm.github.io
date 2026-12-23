// Синхронный тяжёлый скрипт
var startTime = new Date();

function heavyCalculation() {
    var result = 0;
    for (var i = 0; i < 10000000; i++) {
        result += i * Math.random();
    }
    return result;
}

heavyCalculation();

// Блокировка основного потока
window.onload = function() {
    var banner = document.querySelector('.banner');
    if (banner) {
        banner.style.height = '600px';
    }
    console.log('Load time: ' + (new Date() - startTime) + 'ms');
};