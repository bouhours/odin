<?php
/*
 * Author: Cédric BOUHOURS
 * This code is provided under the terms of the Creative Commons Attribution-NonCommercial-NoDerivatives 4.0 International License.
 * Attribution — You must give appropriate credit, provide a link to the license, and indicate if changes were made. You may do so in any reasonable manner, but not in any way that suggests the licensor endorses you or your use.
 * NonCommercial — You may not use the material for commercial purposes.
 * NoDerivatives — If you remix, transform, or build upon the material, you may not distribute the modified material.
 * No additional restrictions — You may not apply legal terms or technological measures that legally restrict others from doing anything the license permits.
 */

namespace install\generators;


use bfmw\Application;
use bfmw\core\ParametersEncoder;
use install\core\SystemInitialisation;
use install\Install;
use odin_v2\repository\Autorisations;
use bfmw\core\PageGenerator;
use bfmw\templating\Templating;


class Accueil extends PageGenerator
{
    public function __construct(Install $application)
    {
        parent::__construct(new Templating("accueil", "accueil.html"));

        switch ($_GET['Step']??0) {
            case 1 : $this->generateStepOne();break;
            case 3 : $this->generateStepTwo();break;
            default : $this->generateStepZero(new SystemInitialisation());break;
        }

        $this->engine->generateCompleteHTML();
    }

    private function generateStepZero(SystemInitialisation $systemInitialisation): void
    {
        $applicationPaths =$systemInitialisation->collectApplicationsPath();
        foreach ($applicationPaths as $unPath) {
            $envFile = $unPath . DIRECTORY_SEPARATOR . '.env';

            if (is_file($envFile)) {
                $this->engine->openBloc('deja_installe');
                return;
            }
        }

        $this->engine->openBloc("no_step");
        $this->engine->affectToHTML([
            "PARAMS" => Application::$globalHelpers
                ->paramGenerator
                ->generateInline("parameter",["step"=>1]),
            "TOKEN_CSRF" => Application::$globalHelpers
                ->csrf
                ->generateInline("param","nextStep")
        ]);

        $nonWritableDirectoryCount = 0;
        foreach ($applicationPaths as $unPath) {
            if (is_writable($unPath)) {
                continue;
            }
            $nonWritableDirectoryCount++;
            $this->engine->affectToBloc("no_step.un_dossier",["DOSSIER" => $unPath]);
        }
        $bloc = $nonWritableDirectoryCount === 0
            ? 'no_step.ok_pour_la_suite'
            : 'no_step.pas_ok_pour_la_suite';

        $this->engine->openBloc($bloc);
    }

    private function generateStepOne() : void
    {
        $this->engine->openBloc("first_step");
        $position = strrpos($_SERVER['HTTP_REFERER'], '/install/');
        $app = "";
        if ($position !== false) {
            $app = substr($_SERVER['HTTP_REFERER'], 0, $position);
        }
        $this->engine->affectToHTML([
            "SERVER_NAME" => $_SERVER['SERVER_NAME'],
            "APP_URL" => $app,
            "TOKEN_CSRF" => Application::$globalHelpers->csrf->generateInline("form","nextStep"),
            "PARAMS" => Application::$globalHelpers->paramGenerator->generateInline("form",["step" => 2])
        ]);
        $this->engine->affectToHTML($_POST??[]);
    }

    private function generateStepTwo() : void
    {
        $this->engine->openBloc("second_step");
    }
}