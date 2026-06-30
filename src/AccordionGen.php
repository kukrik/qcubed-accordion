<?php

    namespace QCubed\Plugin;

    use QCubed\Control\Panel;
    use QCubed\Exception\Caller;
    use QCubed\Exception\InvalidCast;
    use QCubed\Project\Application;

    /**
     * Abstract class AccordionGen, extending from Panel, to represent a customizable
     * accordion widget with various configuration options and initialization states.
     *
     * @property int $Duration The duration of the accordion animation in milliseconds.
     * @property bool $Collapse Whether to collapse the accordion panels when another panel is opened.
     * @property bool $ShowMultiple Whether to allow multiple panels to be open simultaneously.
     * @property array $OpenOnInit An array of panel indices to open initially.
     * @property int|null $ActiveIndex The index of the currently active panel.
     * @property int|string|null $ActivePanel The ID or index of the panel to be activated initially.
     *
     * @package QCubed\Plugin
     */
    abstract class AccordionGen extends Panel
    {
        protected int $intDuration = 300;
        protected bool $blnCollapse = true;
        protected bool $blnShowMultiple = false;
        protected array $arrOpenOnInit = [0];

        protected ?int $intActiveIndex = null;

        protected int|string|null $mixActivePanel = null;

        /**
         * Retrieves the configuration options for the accordion widget.
         *
         * This method prepares an array of options to customize the behavior and appearance
         * of the accordion, including settings for animation duration, collapse behavior,
         * multiple panel visibility, and CSS class customization. It also handles the initialization
         * state of active panels based on provided properties.
         *
         * @return array The configuration options for the accordion widget.
         */
        protected function getAccordionOptions(): array
        {
            $options = [
                'duration' => $this->intDuration,
                'collapse' => $this->blnCollapse,
                'showMultiple' => $this->blnShowMultiple,
                'elementClass' => 'ac',
                'triggerClass' => 'ac-trigger',
                'panelClass' => 'ac-panel',
                'activeClass' => 'is-active',
            ];

            if ($this->mixActivePanel !== null) {
                $options['activePanel'] = $this->mixActivePanel;
            } else {
                $options['openOnInit'] = $this->arrOpenOnInit;
            }

            return $options;
        }

        /**
         * Generates and returns the JavaScript code to be executed at the end of the request lifecycle.
         *
         * This method combines the parent class's JavaScript code with additional scripts specific
         * to initializing the accordion component. It includes configuration options and control ID
         * for proper initialization of the accordion widget.
         *
         * @return string The JavaScript code to be executed.
         * @throws Caller
         */
        public function getEndScript(): string
        {
            $strJS = parent::getEndScript();

            $options = json_encode(
                $this->getAccordionOptions(),
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
            );

            Application::executeJavaScript(
                'window.qcubedAccordion && window.qcubedAccordion.init(' .
                json_encode($this->ControlId) . ', ' . $options . ');'
            );

            return $strJS;
        }

        /**
         * Magic method to get the value of a property dynamically.
         *
         * @param string $strName The name of the property being accessed.
         *
         * @return mixed The value of the corresponding property if it exists, else delegates to the parent::__get
         *     method.
         * @throws Caller
         */
        public function __get(string $strName): mixed
        {
            return match ($strName) {
                'Duration' => $this->intDuration,
                'Collapse' => $this->blnCollapse,
                'ShowMultiple' => $this->blnShowMultiple,
                'OpenOnInit' => $this->arrOpenOnInit,
                'ActiveIndex' => $this->intActiveIndex,
                'ActivePanel' =>$this->mixActivePanel,
                default => parent::__get($strName),
            };
        }

        /**
         * Overrides the magic method __set to handle setting various properties of the class.
         *
         * @param string $strName The name of the property to set.
         * @param mixed $mixValue The value to assign to the specified property.
         *
         * @return void
         * @throws Caller
         * @throws InvalidCast
         */
        public function __set(string $strName, mixed $mixValue): void
        {
            switch ($strName) {
                case 'Duration':
                    $this->intDuration = max(0, (int)$mixValue);
                    $this->blnModified = true;
                    break;

                case 'Collapse':
                    $this->blnCollapse = (bool)$mixValue;
                    $this->blnModified = true;
                    break;

                case 'ShowMultiple':
                    $this->blnShowMultiple = (bool)$mixValue;
                    $this->blnModified = true;
                    break;

                case 'OpenOnInit':
                    $this->arrOpenOnInit = is_array($mixValue)
                        ? array_values(array_map('intval', $mixValue))
                        : [];
                    $this->blnModified = true;
                    break;

                case '_ActiveIndex':
                    $this->intActiveIndex = $mixValue !== null ? (int)$mixValue : null;
                    $this->blnModified = true;
                    break;

                case 'ActivePanel':
                case '_ActivePanel':
                    $this->mixActivePanel = $mixValue;
                    $this->blnModified = true;
                    break;

                default:
                    parent::__set($strName, $mixValue);
            }
        }
    }