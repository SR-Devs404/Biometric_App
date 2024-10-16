// resources/js/theme.js
function setTheme(primaryColor, hoverColor, focusColor,textColor) {
    document.documentElement.style.setProperty('--primary-color', primaryColor);
    document.documentElement.style.setProperty('--primary-hover-color', hoverColor);
    document.documentElement.style.setProperty('--primary-focus-color', focusColor);
    document.documentElement.style.setProperty('--primary-text-color', textColor);
}
