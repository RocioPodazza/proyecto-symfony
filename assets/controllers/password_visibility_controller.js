import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['input', 'eyeOpen', 'eyeClosed'];

    toggle() {
        const isPassword = this.inputTarget.type === 'password';
        this.inputTarget.type = isPassword ? 'text' : 'password';

        if (this.hasEyeOpenTarget && this.hasEyeClosedTarget) {
            // Si pasa a texto visible, oculta el tachado y muestra el abierto
            this.eyeClosedTarget.style.display = isPassword ? 'none' : 'flex';
            this.eyeOpenTarget.style.display = isPassword ? 'flex' : 'none';
        }
    }
}