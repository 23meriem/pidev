import './bootstrap.js';
/*
 * Welcome to your app's main JavaScript file!
 *
 * This file will be included onto the page via the importmap() Twig function,
 * which should already be in your base.html.twig.
 */
import './styles/app.css';

console.log('This log comes from assets/app.js - welcome to AssetMapper! 🎉');

document.addEventListener('click', function(event) {
    const languageSwitcher = event.target.closest('.language-switcher');
    if (languageSwitcher) {
        const languageButton = languageSwitcher.querySelector('.language-button');
        const languageDropdown = languageSwitcher.querySelector('.language-dropdown');

        if (event.target === languageButton || (languageButton && languageButton.contains(event.target))) {
            // Click originated from the button or its children
            if (languageDropdown) {
                languageDropdown.classList.toggle('show');
            }
        } else if (!languageSwitcher.contains(event.target)) {
            // Click was outside the language switcher
            if (languageDropdown) {
                languageDropdown.classList.remove('show');
            }
        }
    } else {
        // If click is anywhere else on the document, close all dropdowns
        document.querySelectorAll('.language-dropdown.show').forEach(function(dropdown) {
            dropdown.classList.remove('show');
        });
    }
});
