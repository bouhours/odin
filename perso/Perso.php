<?php
/*
 * Author: Cédric BOUHOURS
 * This code is provided under the terms of the Creative Commons Attribution-NonCommercial-NoDerivatives 4.0 International License.
 * Attribution — You must give appropriate credit, provide a link to the license, and indicate if changes were made. You may do so in any reasonable manner, but not in any way that suggests the licensor endorses you or your use.
 * NonCommercial — You may not use the material for commercial purposes.
 * NoDerivatives — If you remix, transform, or build upon the material, you may not distribute the modified material.
 * No additional restrictions — You may not apply legal terms or technological measures that legally restrict others from doing anything the license permits.
 */

namespace perso;

use bfmw\Application;

class Perso extends Application
{

    /**
     * @inheritDoc
     */
    public function run(): void
    {
        $this->makeGenerator("bfmw\\generators\\OverallHeader",[$this,true,true,__DIR__,"../odin_v2"]);
        $this->makeGenerator("perso\\generators\\Menu",[$this]);
        $this->makeGenerator("perso\\generators\\".$_SESSION[$this->sessionPage],[$this]);
        $this->makeGenerator("bfmw\\generators\\OverallFooter",[$this]);
    }

    /**
     * @inheritDoc
     */
    public function getFavIcon(): string
    {
        return "../odin_v2/images/favicon.ico";
    }
}