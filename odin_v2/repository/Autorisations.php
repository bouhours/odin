<?php
/*
 * Author: Cédric BOUHOURS
 * This code is provided under the terms of the Creative Commons Attribution-NonCommercial-NoDerivatives 4.0 International License.
 * Attribution — You must give appropriate credit, provide a link to the license, and indicate if changes were made. You may do so in any reasonable manner, but not in any way that suggests the licensor endorses you or your use.
 * NonCommercial — You may not use the material for commercial purposes.
 * NoDerivatives — If you remix, transform, or build upon the material, you may not distribute the modified material.
 * No additional restrictions — You may not apply legal terms or technological measures that legally restrict others from doing anything the license permits.
 */

namespace odin_v2\repository;

class Autorisations extends OdinRepository
{
    public function getIdentite() : array
    {
        $sql = "SELECT *
                FROM common_enseignant
                LEFT JOIN common_enseignant_autorisation ON (ENS_ID=AUTH_ENS_ID)
                WHERE ENS_ID = ".CURRENT_ID;
        return $this->connector->getData($sql);
    }

    public function identifier(string $login) : array
    {
        $req = "SELECT *
                FROM common_enseignant
                WHERE ENS_LOGIN = '$login'";
        return $this->connector->getData($req);

    }

}
