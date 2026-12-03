import { Controller } from '@hotwired/stimulus';

// The Twig component supplies the element's configuration before it is upgraded.
export default class extends Controller {
    async connect() {
        if (customElements.get('deep-chat')) return;

        try {
            await import('deep-chat/dist/deepChat.bundle.js');
        } catch (error) {
            this.element.textContent = 'Chat could not load. Reload the page to try again.';
            console.error('Could not load Deep Chat', error);
        }
    }
}
