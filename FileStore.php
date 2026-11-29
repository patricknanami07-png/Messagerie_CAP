<?php

namespace App\Service;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\ParameterType;
use Psr\Log\LoggerInterface;

/**
 * Copie durable des fichiers envoyés (photos, pièces jointes, messages vocaux) dans PostgreSQL.
 *
 * Le disque du serveur Render est éphémère : sans cette copie, les fichiers disparaissent à chaque
 * redémarrage ou déploiement. Le disque reste le cache rapide ; la base sert de sauvegarde et
 * permet de recréer le fichier à la demande.
 */
final class FileStore
{
    public function __construct(
        private readonly Connection $connection,
        private readonly LoggerInterface $logger,
    ) {
    }

    public function save(string $filename, string $path, ?string $mimeType = null): bool
    {
        $stream = @fopen($path, 'rb');
        if (false === $stream) {
            $this->logger->error('FileStore : fichier illisible, copie en base impossible', ['file' => $filename]);

            return false;
        }

        try {
            $this->connection->executeStatement(
                'INSERT INTO stored_files (filename, mime_type, size, content) VALUES (?, ?, ?, ?) ON CONFLICT (filename) DO NOTHING',
                [$filename, $mimeType ?: 'application/octet-stream', (int) filesize($path), $stream],
                [ParameterType::STRING, ParameterType::STRING, ParameterType::INTEGER, ParameterType::LARGE_OBJECT],
            );

            return true;
        } catch (\Throwable $e) {
            $this->logger->error('FileStore : échec de la copie en base', ['file' => $filename, 'error' => $e->getMessage()]);

            return false;
        } finally {
            fclose($stream);
        }
    }

    /**
     * Recrée le fichier sur le disque à partir de la base. Retourne false s'il n'existe pas.
     */
    public function restore(string $filename, string $path): bool
    {
        try {
            $content = $this->connection->fetchOne('SELECT content FROM stored_files WHERE filename = ?', [$filename]);
        } catch (\Throwable $e) {
            $this->logger->error('FileStore : lecture en base impossible', ['file' => $filename, 'error' => $e->getMessage()]);

            return false;
        }

        if (false === $content || null === $content) {
            return false;
        }

        $dir = \dirname($path);
        if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) {
            return false;
        }

        $tmp = $path . '.part';
        $out = @fopen($tmp, 'wb');
        if (false === $out) {
            return false;
        }

        if (is_resource($content)) {
            stream_copy_to_stream($content, $out);
            fclose($content);
        } else {
            fwrite($out, (string) $content);
        }
        fclose($out);

        return @rename($tmp, $path);
    }

    public function delete(string $filename): void
    {
        try {
            $this->connection->executeStatement('DELETE FROM stored_files WHERE filename = ?', [$filename]);
        } catch (\Throwable $e) {
            $this->logger->error('FileStore : suppression en base impossible', ['file' => $filename, 'error' => $e->getMessage()]);
        }
    }
}
