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

class Enseignants extends OdinRepository
{
    /**
     * Updates a specified field for an enseignant record using the provided binding data.
     *
     * @param array $binding Binding data containing the field name, value, and ENS_ID condition.
     * @return bool True if the update request is executed successfully, false otherwise.
     */
    public function bindEnseignant(array $binding): bool
    {
        if (empty($binding['value'])) {
            return false;
        }
        $req = "UPDATE common_enseignant SET {$binding['field']}='{$binding['value']}' WHERE ENS_ID={$binding['where']}";
        return $this->connector->execRequest($req);
    }
}
