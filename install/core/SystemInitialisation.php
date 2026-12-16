<?php
/*
 *  Author: Cédric BOUHOURS
 *  This code is provided under the terms of the Creative Commons Attribution-NonCommercial-NoDerivatives 4.0 International License.
 *  Attribution — You must give appropriate credit, provide a link to the license, and indicate if changes were made. You may do so in any reasonable manner, but not in any way that suggests the licensor endorses you or your use.
 *  NonCommercial — You may not use the material for commercial purposes.
 *  NoDerivatives — If you remix, transform, or build upon the material, you may not distribute the modified material.
 *  No additional restrictions — You may not apply legal terms or technological measures that legally restrict others from doing anything the license permits.
 */

namespace install\core;

use InvalidArgumentException;
use RuntimeException;

/**
 * Coordinates the initial setup of the system during installation.
 *
 * Discovers application directories, validates and opens the database connection,
 * generates environment configuration files for each detected application, and
 * installs the database structure required by the system.
 *
 * Configuration values are normalized before being written, and installation
 * failures are reported through runtime exceptions.
 */
class SystemInitialisation
{
    /**
     * Collects the paths of application directories located two levels above the current directory,
     * excluding hidden entries, known non-application directories, and non-directory entries.
     *
     * @return array List of absolute application directory paths.
     */
    public function collectApplicationsPath(): array
    {
        $retour = [];
        $chemin = dirname(__DIR__, 2);
        foreach (scandir($chemin) as $element) {
            if (str_starts_with($element,".") ||
                $element === "docs" ||
                $element == "install" ||
                $element == "vendor" ||
                $element == "odin_v2" ||
                ! is_dir($chemin . DIRECTORY_SEPARATOR . $element)) {
                    continue;
            }

            $retour[] = $chemin . DIRECTORY_SEPARATOR . $element ;
        }

        return $retour;
    }

    /**
     * Initializes the system by validating the database connection, generating application configuration files,
     * and installing the required database structure.
     *
     * @param InstallDB $connector Database installation connector used to test the connection and install the structure.
     * @param array $data Configuration values used for database connection and generated environment files.
     *
     * @return void
     *
     * @throws InvalidArgumentException If the database connection test fails.
     * @throws RuntimeException If installing the database structure fails.
     */
    public function initializeSystem(InstallDB $connector, array $data) : void {
        $data['bfmw_orig__DB_DATABASE'] = "odin_v2";
        $retour = $connector->testConnectionAndConnect($data['bfmw_orig__DB_SERVER'],$data['bfmw_orig__DB_USER'],$data['bfmw_orig__DB_PWD'],$data['bfmw_orig__DB_DATABASE']);
        if ($retour !== null) {
            throw new InvalidArgumentException($retour);
        }
        $data_filtered = [];
        foreach ($data as $key => $value) {
            $new_key = str_replace("bfmw_orig_", "", $key);
            $data_filtered[$new_key] = $value;
        }
        foreach ($this->collectApplicationsPath() as $path) {
            $this->createConfigFile($path.DIRECTORY_SEPARATOR.".env",$data_filtered);
        }
        try {
            $connector->installStructure("structure.sql");
        } catch (InvalidArgumentException $e) {
            throw new RuntimeException($e);
        }
    }

    /**
     * Creates a configuration file from the provided configuration values.
     *
     * @param string $cheminConfig Path to the configuration file to write.
     * @param array $configFile Configuration values used to build the file content.
     *
     * @return void
     *
     * @throws RuntimeException If the configuration file cannot be written.
     */
    private function createConfigFile(string $cheminConfig, array $configFile): void
    {
        $contenu = '';

        foreach ($configFile as $key => $line) {
            if (str_starts_with($key, 'bfmw_num_')) {
                continue;
            }
            if (str_starts_with($key, '_')) {
                $key = substr($key, 1);
                $contenu .= $key . '=' . $line . PHP_EOL;
            }
        }

        $contenu = $contenu . "APP_DIRECTORY=" . DIRECTORY_SEPARATOR . basename(dirname($cheminConfig)) . DIRECTORY_SEPARATOR .PHP_EOL;

        if (file_put_contents($cheminConfig, $contenu, LOCK_EX) === false) {
            throw new RuntimeException(
                "Impossible d'écrire le fichier de configuration."
            );
        }
    }
}