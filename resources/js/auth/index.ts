import { hideAlert, togglePasswordVisibility } from '../utils';

import "../../css/modules/auth.css";

document.addEventListener("DOMContentLoaded", () => {

    const button =
        document.getElementById("passwordToggle");

    if (!(button instanceof HTMLButtonElement)) {
        return;
    }

    button.addEventListener("click", () => {
        togglePasswordVisibility(
            "password",
            "passwordToggle",
            "passwordToggleIcon"
        );
    });

    hideAlert("alertSuccess");

});