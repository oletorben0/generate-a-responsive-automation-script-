<?php

class ResponsiveAutomationScriptGenerator {
  private $scriptType;
  private $trigger;
  private $actions;

  public function __construct($scriptType, $trigger, $actions) {
    $this->scriptType = $scriptType;
    $this->trigger = $trigger;
    $this->actions = $actions;
  }

  public function generateScript() {
    switch ($this->scriptType) {
      case 'webhook':
        return $this->generateWebhookScript();
      case 'cronjob':
        return $this->generateCronjobScript();
      default:
        return 'Invalid script type';
    }
  }

  private function generateWebhookScript() {
    $script = '';
    $script .= '<?php' . PHP_EOL;
    $script .= '// Trigger: ' . $this->trigger . PHP_EOL;
    $script .= 'if (' . $this->getTriggerCondition() . ') {' . PHP_EOL;
    foreach ($this->actions as $action) {
      $script .= '  ' . $this->getActionCode($action) . PHP_EOL;
    }
    $script .= '}' . PHP_EOL;
    $script .= '?>';
    return $script;
  }

  private function generateCronjobScript() {
    $script = '';
    $script .= '#!/usr/bin/env php' . PHP_EOL;
    $script .= '// Trigger: ' . $this->trigger . PHP_EOL;
    $script .= 'php' . PHP_EOL;
    foreach ($this->actions as $action) {
      $script .= '  ' . $this->getActionCode($action) . PHP_EOL;
    }
    return $script;
  }

  private function getTriggerCondition() {
    // Implement trigger condition logic based on $this->trigger
    // For example:
    return '$_POST["keyword"] == "hello"';
  }

  private function getActionCode($action) {
    // Implement action code logic based on $action
    // For example:
    return 'echo "Hello, World!";';
  }
}

// Example usage
$generator = new ResponsiveAutomationScriptGenerator('webhook', '$_POST["keyword"] == "hello"', [
  'echo "Hello, World!";',
  'mail("user@example.com", "Hello from automation!");'
]);
echo $generator->generateScript();

?>