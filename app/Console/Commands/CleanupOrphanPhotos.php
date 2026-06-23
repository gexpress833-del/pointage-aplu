<?php

namespace App\Console\Commands;

use App\Models\Agent;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class CleanupOrphanPhotos extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cleanup:orphan-photos {--dry-run : Simuler la suppression sans supprimer réellement}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Nettoyer les photos d\'agents orphelines dans le stockage';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $dryRun = $this->option('dry-run');
        
        if ($dryRun) {
            $this->info('Mode simulation (dry-run) : Aucun fichier ne sera supprimé.');
        }

        // Récupérer tous les chemins de photos valides depuis la base de données
        $validPhotos = Agent::whereNotNull('photo')
            ->pluck('photo')
            ->filter()
            ->map(function ($path) {
                // Normaliser le chemin pour correspondre au stockage
                return ltrim(str_replace('\\', '/', $path), '/');
            })
            ->toArray();

        $this->info('Photos valides en base de données : ' . count($validPhotos));

        // Récupérer tous les fichiers dans le répertoire agents
        $allFiles = Storage::disk('public')->files('agents');
        $this->info('Fichiers trouvés dans le stockage : ' . count($allFiles));

        // Identifier les fichiers orphelins
        $orphanFiles = array_diff($allFiles, $validPhotos);
        
        if (empty($orphanFiles)) {
            $this->info('Aucun fichier orphelin trouvé.');
            return self::SUCCESS;
        }

        $this->warn('Fichiers orphelins trouvés : ' . count($orphanFiles));
        
        foreach ($orphanFiles as $file) {
            $fileSize = Storage::disk('public')->size($file);
            $fileSizeKB = round($fileSize / 1024, 2);
            
            if ($dryRun) {
                $this->line("  - {$file} ({$fileSizeKB} KB) [SIMULATION]");
            } else {
                Storage::disk('public')->delete($file);
                $this->line("  - {$file} ({$fileSizeKB} KB) [SUPPRIMÉ]");
            }
        }

        if (!$dryRun) {
            $this->info('Nettoyage terminé avec succès.');
        } else {
            $this->info('Simulation terminée. Utilisez --dry-run=false pour supprimer réellement les fichiers.');
        }

        return self::SUCCESS;
    }
}
