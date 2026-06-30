<?php

    namespace QCubed\Plugin;

    require_once __DIR__ . '/AccordionGen.php';

    use QCubed\Project\Control\FormBase;
    use QCubed\Project\Control\ControlBase;
    use QCubed\Exception\Caller;
    use QCubed\Exception\InvalidCast;
    use QCubed\QString;

    /**
     * Class Accordion
     *
     * @property array $Items
     *
     * A class that represents an accordion UI control, allowing for the addition
     * of multiple collapsible content panels. The accordion utilizes child items
     * that can be expanded or collapsed by user interaction.
     *
     * @package QCubed\Plugin
     */
    class Accordion extends AccordionGen
    {
        protected array $arrItems = [];

        /**
         * Constructor for the class.
         *
         * @param ControlBase|FormBase $objParentObject The parent object to which this control belongs.
         * @param string|null $strControlId Optional control ID for this instance.
         *
         * @return void
         * @throws Caller
         */
        public function __construct(ControlBase|FormBase $objParentObject, ?string $strControlId = null)
        {
            parent::__construct($objParentObject, $strControlId);
            $this->registerFiles();
        }

        /**
         * Registers required CSS and JavaScript files for the accordion control.
         *
         * @return void
         * @throws Caller
         */
        protected function registerFiles(): void
        {
            $this->AddCssFile(QCUBED_ACCORDION_ASSETS_URL . "/css/accordion.min.css");
            $this->AddJavascriptFile(QCUBED_ACCORDION_ASSETS_URL . "/js/accordion.min.js");
            $this->AddJavascriptFile(QCUBED_ACCORDION_ASSETS_URL . "/js/qcubed.accordion.js");
        }

        /**
         * Generates the HTML markup for the control.
         *
         * Iterates through the `arrItems` array and constructs the HTML content for each item.
         * Each item is rendered as a collapsible panel with a header and content section.
         * If the item lacks a title, it is skipped during rendering.
         *
         * @return string The generated HTML for the control.
         */
        protected function getControlHtml(): string
        {
            $strHtml = '';

            foreach ($this->arrItems as $index => $item) {
                $key = (string)($item['key'] ?? $index);
                $title = QString::htmlEntities((string)($item['title'] ?? ''));
                $content = (string)($item['content'] ?? '');

                if ($title === '') {
                    continue;
                }

                $strHtml .= _nl('<div class="ac" data-panel-key="' . QString::htmlEntities($key) . '">');
                $strHtml .= _nl(_indent('<h2 class="ac-header">', 1));
                $strHtml .= _nl(_indent('<button type="button" class="ac-trigger">' . $title . '</button>', 2));
                $strHtml .= _nl(_indent('</h2>', 1));
                $strHtml .= _nl(_indent('<div class="ac-panel">', 1));
                $strHtml .= _nl(_indent('<div class="ac-content">' . $content . '</div>', 2));
                $strHtml .= _nl(_indent('</div>', 1));
                $strHtml .= _nl('</div>');
            }

            return $this->renderTag(
                'div',
                ['class' => 'accordion-container'],
                null,
                $strHtml
            );
        }

        /**
         * Adds a new item to the internal array of items and marks the object as modified.
         *
         * @param int|string $key The unique identifier for the item.
         * @param string $title The title of the item.
         * @param string $content The content or description of the item.
         * @param bool $disabled Optional. Specifies whether the item is disabled. Defaults to false.
         *
         * @return static Returns the current instance for method chaining.
         */
        public function addItem(
            int|string $key,
            string $title,
            string $content,
            bool $disabled = false
        ): static {

            $this->arrItems[] = [
                'key' => $key,
                'title' => $title,
                'content' => $content,
                'disabled' => $disabled,
            ];

            $this->blnModified = true;

            return $this;
        }

        /**
         * Retrieves the value of a specified property dynamically.
         *
         * @param string $strName The name of the property to retrieve.
         *
         * @return mixed The value of the requested property. Returns the value of 'Items' if requested, or delegates
         *     to the parent class for unhandled properties.
         * @throws Caller
         */
        public function __get(string $strName): mixed
        {
            return match ($strName) {
                'Items' => $this->arrItems,
                default => parent::__get($strName),
            };
        }

        /**
         * Sets the value of a property dynamically. Updates the internal items array if "Items" is provided.
         *
         * @param string $strName The name of the property to set.
         * @param mixed $mixValue The value to assign to the property.
         *
         * @return void
         * @throws Caller
         * @throws InvalidCast
         */
        public function __set(string $strName, mixed $mixValue): void
        {
            switch ($strName) {
                case 'Items':
                    $this->arrItems = is_array($mixValue) ? $mixValue : [];
                    $this->blnModified = true;
                    break;

                default:
                    parent::__set($strName, $mixValue);
            }
        }
    }