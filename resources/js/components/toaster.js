import Toastify from 'toastify-js';

export function setToaster({ message, type }) {
    const successIcon = `
    <svg class="shrink-0 size-4 text-white mt-0.5"
        xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
            <path
                d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z">
            </path>
    </svg>`
    const errorIcon = `
    <svg class="shrink-0 size-4 text-white mt-0.5" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM5.354 4.646a.5.5 0 1 0-.708.708L7.293 8l-2.647 2.646a.5.5 0 0 0 .708.708L8 8.707l2.646 2.647a.5.5 0 0 0 .708-.708L8.707 8l2.647-2.646a.5.5 0 0 0-.708-.708L8 7.293 5.354 4.646z"></path>
    </svg>`

    const icon = type === 'success' ? successIcon : errorIcon;
    const bgColor = type === 'success' ? 'bg-teal-400' : 'bg-red-400';
    const markup = `
    <div id="close-toast" class="max-w-xs ${bgColor} border border-gray-200 rounded-xl shadow-lg dark:bg-neutral-800 dark:border-neutral-700"
        role="alert" tabindex="-1" aria-labelledby="hs-toast-success-example-label">
        <div class="flex p-4">
            <div class="shrink-0">
                ${icon}
            </div>
            <div class="ms-3">
                <p id="hs-toast-success-example-label" class="text-sm text-white">
                    ${message}
                </p>
            </div>
            <div class="ms-auto flex items-center space-x-3">
                <button type="button"
                    class=" inline-flex shrink-0 justify-center items-center size-5 rounded-lg text-white opacity-50 hover:opacity-100 focus:outline-hidden focus:opacity-100 dark:text-white"
                    aria-label="Close">
                    <span class="sr-only">Close</span>
                    <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M18 6 6 18"></path>
                        <path d="m6 6 12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>
      `;

    Toastify({
        text: markup,
        className: "hs-toastify-on:opacity-100 opacity-0 fixed -top-37.5 right-5 z-90 transition-all duration-300 w-80 bg-white text-sm text-gray-700 border border-gray-200 rounded-xl shadow-lg [&>.toast-close]:hidden",
        duration: 3000,
        close: true,
        escapeMarkup: false
    }).showToast();

    setTimeout(() => {
        const toast = document.querySelector('.toastify');
        const closeBtn = toast?.querySelector('button');

        closeBtn?.addEventListener('click', () => {
            toast.remove();
        });
    }, 0);
}

window.setToaster = setToaster;
