<?php namespace ProcessWire;

class ConfigSwitch extends WireData implements Module {
    public static function getModuleInfo() {
        return [
            'title' => 'Config Switch',
            'version' => '0.1.2',
            'author' => 'Unplugged',
            'summary' => 'Switch admin debug and module installation options for your session under Modules > New.',
            'autoload' => 'template=admin',
            'singular' => true,
            'icon' => 'toggle-on',
            'requires' => ['ProcessWire>=3.0.210', 'PHP>=7.4']
        ];
    }

    private const KEYS = ['debug','directory','download','upload'];
    private $options = [];

    public function ready() {
        $w = $this->wire();
        if (!$w->user->isSuperuser() || $w->page->template->name !== 'admin') return;
        $state = $w->session->getFor($this, 'switches');
        if (($state['user'] ?? null) === (int)$w->user->id) {
            $this->options = $state['options'];
        }

        if (isset($this->options['debug'])) $w->config->debug = $this->options['debug'];
        foreach (['execute','executeDownload','executeUpload','executeDownloadURL','executeInstallConfirm'] as $method) {
            $this->addHookBefore("ProcessModule::$method", $this, 'applyOptions');
        }
        $this->addHookAfter('ProcessModule::execute', $this, 'renderSwitches');
    }

    public function applyOptions(HookEvent $event) {
        $w = $this->wire();
        if (!$w->user->isSuperuser()) return;
        $command = $w->input->post('configSwitchAction');
        if ($event->method === 'execute' && $command !== null) {
            if (!$w->session->CSRF->hasValidToken('ConfigSwitch')) {
                throw new WireCSRFException('Config Switch session expired. Reload Modules and try again.');
            }
            $options = $this->options;
            if ($command === 'off') {
                $options = array_fill_keys(self::KEYS, false);
            } elseif ($command === 'reset') {
                $options = [];
            } elseif (is_string($command) && preg_match('/^(debug|directory|download|upload):([01])$/D', $command, $match)) {
                $options[$match[1]] = $match[2] === '1';
            } else {
                throw new WireException('Invalid Config Switch action');
            }
            $w->session->setFor($this, 'switches', ['user'=>(int)$w->user->id, 'options'=>$options]);
            $w->session->redirect($w->page->url . '?WireTab=tab_new_modules', 303);
            return;
        }
        if (!$this->options) return;
        $install = (array)$w->config->moduleInstall;
        foreach (['directory','download','upload'] as $type) {
            if (isset($this->options[$type])) $install[$type] = $this->options[$type];
        }
        $w->config->moduleInstall = $install;
    }

    public function renderSwitches(HookEvent $event) {
        $w = $this->wire();
        if (!$w->user->isSuperuser() || strpos((string)$event->return, 'tab_new_modules') === false) return;
        $base = $w->config->urls->ConfigSwitch;
        $w->config->styles->add($base.'switch.css?v=012');
        $w->config->scripts->add($base.'switch.js?v=012');
        // Match the language rendered by the admin theme, even on multilingual sites.
        $theme = $w->adminTheme ?? null;
        $lang = $theme ? $theme->_('en') : 'en';
        $sv = preg_match('/^sv(?:[-_]|$)/i', (string)$lang);
        $labels = $sv ? ['Debug','Modulkatalog','URL','ZIP-fil'] : ['Debug','Directory','URL','Upload'];
        // Keep our POST separate from ProcessModule's upload form.
        $out = '<form method="post" id="cs-session" hidden>'.$w->session->CSRF->renderInput('ConfigSwitch').'</form>';
        $out .= '<div id="cs-controls" hidden role="group" aria-label="Config Switch"><strong><i class="fa fa-sliders" aria-hidden="true"></i> Config Switch</strong>';
        $button = '<button type="submit" form="cs-session" name="configSwitchAction" ';
        foreach (self::KEYS as $i => $key) {
            $value = $key === 'debug' ? $w->config->debug : ($w->config->moduleInstall[$key] ?? false);
            $on = $value === 'debug' ? (bool)$w->config->debug : (bool)$value;
            $out .= $button.'role="switch" aria-checked="'.($on?'true':'false').'" value="'.$key.':'.($on?'0':'1').'">'.
                $labels[$i].'<span aria-hidden="true"></span></button>';
        }
        $out .= '<small>'.($sv?'Min adminsession':'My admin session').'</small>';
        $out .= $button.'value="off">'.($sv?'Stäng av alla':'Turn all off').'</button>';
        if ($this->options) $out .= $button.'value="reset">'.($sv?'Återställ':'Reset').'</button>';
        $event->return .= $out.'</div>';
    }
}
