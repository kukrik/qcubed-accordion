(function (window, document) {
    "use strict";

    window.qcubedAccordion = window.qcubedAccordion || {
        instances: {},

        destroy: function (controlId) {
            if (!this.instances[controlId]) {
                return;
            }

            if (typeof this.instances[controlId].destroy === "function") {
                this.instances[controlId].destroy();
            }

            delete this.instances[controlId];
        },

        init: function (controlId, options) {
            const root = document.getElementById(controlId);

            if (!root || typeof window.Accordion !== "function") {
                return;
            }

            this.destroy(controlId);

            options = options || {};

            if (Object.prototype.hasOwnProperty.call(options, "activePanel") && options.activePanel !== null) {
                const items = Array.prototype.slice.call(
                    root.querySelectorAll("." + (options.elementClass || "ac"))
                );

                let activeIndex = -1;

                for (let i = 0; i < items.length; i++) {
                    if (items[i].getAttribute("data-panel-key") === String(options.activePanel)) {
                        activeIndex = i;
                        break;
                    }
                }

                if (activeIndex >= 0) {
                    options.openOnInit = [activeIndex];
                }
            }

            options.onOpen = function (element) {
                const panelKey = element.getAttribute("data-panel-key");

                if (!panelKey) {
                    return;
                }

                if (window.qcubed && typeof window.qcubed.recordControlModification === "function") {
                    window.qcubed.recordControlModification(controlId, "_ActivePanel", panelKey);
                }
            };

            this.instances[controlId] = new window.Accordion(root, options);
        }
    };
})(window, document);