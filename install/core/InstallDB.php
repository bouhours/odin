<?php
/*
 * Author: Cédric BOUHOURS
 * This code is provided under the terms of the Creative Commons Attribution-NonCommercial-NoDerivatives 4.0 International License.
 * Attribution — You must give appropriate credit, provide a link to the license, and indicate if changes were made. You may do so in any reasonable manner, but not in any way that suggests the licensor endorses you or your use.
 * NonCommercial — You may not use the material for commercial purposes.
 * NoDerivatives — If you remix, transform, or build upon the material, you may not distribute the modified material.
 * No additional restrictions — You may not apply legal terms or technological measures that legally restrict others from doing anything the license permits.
 */

namespace install\core;

use bfmw\core\DBConnector;
use Exception;
use InvalidArgumentException;
use mysqli;
use mysqli_sql_exception;
use Override;

/**
 * Installation-focused database connector for initializing a MySQL schema.
 *
 * Validates and opens a mysqli connection, configures it for UTF-8, and executes
 * SQL structure files through multi-query execution. Most DBConnector methods are
 * placeholder implementations intended to satisfy the interface during the
 * installation process.
 *
 * @see DBConnector
 */
class InstallDB implements DBConnector
{
    protected mysqli $conn;

    /**
     * Tests the database server address, attempts to establish a MySQL connection,
     * and stores the connection when successful.
     *
     * @param string $serveur Database server IP address or hostname.
     * @param string $user Database username.
     * @param string $pwd Database password.
     * @param string $database Database name.
     * @return string|null Error message if the server cannot be resolved or the connection fails, null on success.
     */
    function testConnectionAndConnect(string $serveur, string $user, string $pwd, string $database) : ?string
    {
        if (!filter_var($serveur, FILTER_VALIDATE_IP)
            && gethostbyname($serveur) === $serveur) {
            return 'Serveur de base de données introuvable';
        }
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $this->conn = new mysqli($serveur, $user, $pwd, $database);
        } catch (mysqli_sql_exception $e) {
            return $e->getMessage();
        }

        $this->conn->set_charset('utf8');
        return null;
    }

    #[Override]
    function connect(): void
    {}

    #[Override]
    function disconnect(): void
    {
    }

    #[Override]
    function getData(string $req): array
    {
        return [];
    }

    #[Override]
    function getFirstData(string $req): array
    {
        return [];
    }

    #[Override]
    function getDataWithKey(string $clef, string $req): array
    {
        return [];
    }

    #[Override]
    function doRequest(string $req)
    {}

    #[Override]
    function execRequest(string $req): bool
    {
        return false;
    }

    #[Override]
    function execMultiRequest(string $req): bool
    {
        return false;
    }

    #[Override]
    function execRequestReturnAffectedLines(string $req): int
    {
        return -1;
    }

    #[Override]
    function execRequestReturnLastId(string $req): int
    {
        return -1;
    }

    #[Override]
    function startTransaction(): void
    {}

    #[Override]
    function commit(): void
    {}

    #[Override]
    function rollback(): void
    {}

    #[Override]
    function createData(string $table_name, array $data, int $fields_to_use, bool $show_query = false): int
    {
       return -1;
    }

    /**
     * Reads and executes the SQL statements contained in the specified file to install
     * the database structure.
     *
     * @param string $file Path to the SQL file to execute.
     * @return void
     */
    public function installStructure(string $file) : void
    {
        $sql = file_get_contents($file);

        if ($sql === false) {
            throw new InvalidArgumentException('Impossible de lire le fichier SQL');
        }

        $this->conn->multi_query($sql);
        do {
            if ($result = $this->conn->store_result()) {
                $result->free();
            }
        } while ($this->conn->more_results() && $this->conn->next_result());
    }
}