<?php
    require_once('qcubed.inc.php');

    require_once('../src/Accordion.php');

    error_reporting(E_ALL); // Error engine - always ON!
    ini_set('display_errors', TRUE); // Error display - OFF in production env or real server
    ini_set('log_errors', TRUE); // Error logging

    use QCubed as Q;
    use QCubed\Exception\Caller;
    use QCubed\Exception\InvalidCast;
    use QCubed\Project\Control\FormBase as Form;
    /**
     * Class AccordionForm
     *
     * Represents a form that initializes and manages two slider components for the application.
     * This class sets up a main slider and a sponsor slider with specific configurations,
     * including data binding and custom properties for styling and functionality.
     */
    class AccordionForm extends Form
    {
        protected Q\Plugin\Accordion $objAccordion;
 
        /**
         * Initializes and configures two slider components for the application.
         *
         * The method sets up a main slider and a sponsor slider, assigns
         * their respective data using predefined configurations, and applies
         * custom properties for functionality, styling, and behavior.
         *
         * @return void This function does not return any value.
         * @throws Caller
         * @throws InvalidCast
         */
        protected function formCreate(): void
        {
            $this->objAccordion = new Q\Plugin\Accordion($this);
            $this->objAccordion->ActivePanel = 2;

            $this->objAccordion->Items = [
                [
                    'key' => 2,
                    'title' => 'Tulemused',
                    'content' => '<p>Siia tulevad tulemused.</p>',
                ],
                [
                    'key' => 1,
                    'title' => 'Juhendid',
                    'content' => '<p>Siia tulevad juhendid.</p>',
                ],
            ];
        }
    }
    AccordionForm::run('AccordionForm');