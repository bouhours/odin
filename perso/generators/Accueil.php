<?php
/*
 * Author: Cédric BOUHOURS
 * This code is provided under the terms of the Creative Commons Attribution-NonCommercial-NoDerivatives 4.0 International License.
 * Attribution — You must give appropriate credit, provide a link to the license, and indicate if changes were made. You may do so in any reasonable manner, but not in any way that suggests the licensor endorses you or your use.
 * NonCommercial — You may not use the material for commercial purposes.
 * NoDerivatives — If you remix, transform, or build upon the material, you may not distribute the modified material.
 * No additional restrictions — You may not apply legal terms or technological measures that legally restrict others from doing anything the license permits.
 */

namespace perso\generators;


use bfmw\Application;
use odin_v2\repository\Autorisations;
use perso\Perso;
use bfmw\core\PageGenerator;
use bfmw\templating\Templating;


class Accueil extends PageGenerator
{
    public function __construct(Perso $application)
    {
        parent::__construct(new Templating("accueil", "accueil.html"));
        $application->getAuthenticators()->breakSession();
        $this->engine->affectToHTML($_SESSION['WHOAMI']);
        $this->engine->affectToHTML(new Autorisations()->getIdentite());
        $this->engine->affectToHTML([
            "IS_ADMIN" => $application->getAuthenticators()->isAdmin(),
            "TOKEN_CSRF_PARAM" => Application::$globalHelpers->csrf->generateInline("param","modifierFicheIdentite", false),
            "BFMW_FAMILLE_BINDING" => Application::$globalHelpers->paramGenerator->generateInline("param",array(
                "where" => CURRENT_ID,
                "field" => "ENS_NOM_DE_FAMILLE",
                "tag" => "ens_modification"
            ),false),
            "BFMW_PRENOM_BINDING" => Application::$globalHelpers->paramGenerator->generateInline("param",array(
                "where" => CURRENT_ID,
                "field" => "ENS_PRENOM",
                "tag" => "ens_modification"
            ),false),
            "BFMW_NOM_BINDING" => Application::$globalHelpers->paramGenerator->generateInline("param",array(
                "where" => CURRENT_ID,
                "field" => "ENS_NOM",
                "tag" => "ens_modification"
            ),false),
            "BFMW_MAIL_BINDING" => Application::$globalHelpers->paramGenerator->generateInline("param",array(
                "where" => CURRENT_ID,
                "field" => "ENS_MAIL",
                "tag" => "ens_modification"
            ),false)
        ]);

        $this->engine->generateCompleteHTML();
    }
}