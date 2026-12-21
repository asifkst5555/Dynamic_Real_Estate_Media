<?php

namespace Database\Seeders;

use App\Models\ClientProject;
use App\Models\ClientProjectComment;
use App\Models\ClientProjectMedia;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use ZipArchive;

class DemoMediaSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@dynamic.com')->first();
        $clientUser = User::query()->where('email', 'client@dynamic.com')->first();
        $photographer = User::query()->where('email', 'photographer@dynamic.com')->first();
        $editor = User::query()->where('email', 'editor@dynamic.com')->first();

        $projects = ClientProject::query()
            ->whereIn('title', [
                '45 Kingsley Wharf - Signature Launch',
                '12 Aurora Tower - Skyline Collection',
                '88 Bellevue Heights - Estate Premiere',
                '240 Crescent Harbor - Loft Reveal',
            ])
            ->get()
            ->keyBy('title');

        $mediaPlan = [
            '45 Kingsley Wharf - Signature Launch' => [
                ['source' => 'public/assets/media/portfolio/photos/photos1.webp', 'name' => 'kingsley-exterior-raw.webp', 'type' => 'image', 'stage' => 'raw', 'uploader' => $photographer],
                ['source' => 'public/assets/media/portfolio/photos/photos2.webp', 'name' => 'kingsley-living-proof.webp', 'type' => 'image', 'stage' => 'edited', 'uploader' => $editor],
            ],
            '12 Aurora Tower - Skyline Collection' => [
                ['source' => 'public/assets/media/portfolio/drone/drone1.webp', 'name' => 'aurora-skyline-drone-raw.webp', 'type' => 'image', 'stage' => 'raw', 'uploader' => $photographer],
                ['source' => 'public/assets/media/portfolio/photos/photos3.webp', 'name' => 'aurora-penthouse-raw.webp', 'type' => 'image', 'stage' => 'raw', 'uploader' => $photographer],
                ['raw_zip' => true, 'name' => 'aurora-tower-raw-footage.zip', 'files' => ['public/assets/media/portfolio/drone/drone1.webp', 'public/assets/media/portfolio/photos/photos3.webp'], 'uploader' => $photographer],
            ],
            '88 Bellevue Heights - Estate Premiere' => [
                ['source' => 'public/assets/media/portfolio/photos/photos4.webp', 'name' => 'bellevue-estate-raw.webp', 'type' => 'image', 'stage' => 'raw', 'uploader' => $photographer],
                ['source' => 'public/assets/media/portfolio/photos/photos5.webp', 'name' => 'bellevue-salon-edited.webp', 'type' => 'image', 'stage' => 'edited', 'uploader' => $editor],
                ['source' => 'public/assets/media/portfolio/drone/drone2.webp', 'name' => 'bellevue-aerial-edited.webp', 'type' => 'image', 'stage' => 'edited', 'uploader' => $editor],
                ['raw_zip' => true, 'name' => 'bellevue-raw-capture.zip', 'files' => ['public/assets/media/portfolio/photos/photos4.webp', 'public/assets/media/portfolio/drone/drone2.webp'], 'uploader' => $photographer],
            ],
            '240 Crescent Harbor - Loft Reveal' => [
                ['source' => 'public/assets/media/portfolio/photos/photos6.webp', 'name' => 'crescent-loft-raw.webp', 'type' => 'image', 'stage' => 'raw', 'uploader' => $photographer],
                ['source' => 'public/assets/media/portfolio/photos/photos7.webp', 'name' => 'crescent-loft-final.webp', 'type' => 'image', 'stage' => 'edited', 'uploader' => $editor],
                ['source' => 'public/assets/media/portfolio/photos/photos8.webp', 'name' => 'crescent-terrace-final.webp', 'type' => 'image', 'stage' => 'edited', 'uploader' => $editor],
                ['final_zip' => true, 'name' => 'crescent-harbor-final-delivery.zip', 'files' => ['public/assets/media/portfolio/photos/photos7.webp', 'public/assets/media/portfolio/photos/photos8.webp'], 'uploader' => $editor],
            ],
        ];

        foreach ($mediaPlan as $projectTitle => $items) {
            $project = $projects->get($projectTitle);
            if (!$project) {
                continue;
            }

            $slug = Str::slug($project->title);

            foreach ($items as $item) {
                $targetPath = 'demo-media/' . $slug . '/' . $item['name'];

                if (!empty($item['raw_zip']) || !empty($item['final_zip'])) {
                    $sizeBytes = $this->putDemoZip($targetPath, (array) ($item['files'] ?? []));
                    $isFinal = !empty($item['final_zip']);

                    ClientProjectMedia::query()->updateOrCreate(
                        ['client_project_id' => $project->id, 'path' => $targetPath],
                        [
                            'uploaded_by' => $item['uploader']?->id,
                            'type' => $isFinal ? 'final_zip' : 'raw_zip',
                            'delivery_stage' => $isFinal ? 'final_zip' : 'raw',
                            'disk' => 'public',
                            'watermark_disk' => null,
                            'watermark_path' => null,
                            'watermark_signature' => null,
                            'original_name' => $item['name'],
                            'mime_type' => 'application/zip',
                            'size_bytes' => $sizeBytes,
                        ]
                    );
                    continue;
                }

                $sourceAbs = base_path((string) $item['source']);
                if (!is_file($sourceAbs)) {
                    continue;
                }

                $bytes = (string) file_get_contents($sourceAbs);
                Storage::disk('public')->put($targetPath, $bytes);

                ClientProjectMedia::query()->updateOrCreate(
                    ['client_project_id' => $project->id, 'path' => $targetPath],
                    [
                        'uploaded_by' => $item['uploader']?->id,
                        'type' => $item['type'],
                        'delivery_stage' => $item['stage'],
                        'disk' => 'public',
                        'watermark_disk' => null,
                        'watermark_path' => null,
                        'watermark_signature' => null,
                        'original_name' => $item['name'],
                        'mime_type' => 'image/webp',
                        'size_bytes' => strlen($bytes),
                    ]
                );
            }
        }

        $commentSpecs = [
            ['45 Kingsley Wharf - Signature Launch', $admin, 'admin', 'Welcome aboard. We have reviewed the listing goals and prepared the launch schedule.'],
            ['45 Kingsley Wharf - Signature Launch', $clientUser, 'client', 'Please make sure the twilight images are prioritized for the first delivery set.'],
            ['12 Aurora Tower - Skyline Collection', $photographer, 'photographer', 'Drone weather window looks good. Raw footage ZIP is uploaded for the editing queue.'],
            ['88 Bellevue Heights - Estate Premiere', $editor, 'editor', 'Editing has started. First proof gallery is uploaded and ready for revision notes.'],
            ['88 Bellevue Heights - Estate Premiere', $admin, 'admin', 'Revision note: warm up the sunset dining room exposure slightly before final export.'],
            ['240 Crescent Harbor - Loft Reveal', $editor, 'editor', 'Final retouched gallery and ZIP delivery package are uploaded and ready for client download.'],
            ['240 Crescent Harbor - Loft Reveal', $admin, 'admin', 'Delivery is complete and the invoice is fully paid.'],
        ];

        foreach ($commentSpecs as [$projectTitle, $user, $role, $body]) {
            $project = $projects->get($projectTitle);
            if (!$project || !$user) {
                continue;
            }

            ClientProjectComment::query()->updateOrCreate(
                ['client_project_id' => $project->id, 'user_id' => $user->id, 'body' => $body],
                ['sender_role' => $role, 'edited_at' => null]
            );
        }
    }

    private function putDemoZip(string $storageRelativePath, array $sourcePaths): int
    {
        $absoluteTarget = Storage::disk('public')->path($storageRelativePath);
        $dir = dirname($absoluteTarget);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        if (class_exists(ZipArchive::class)) {
            $zip = new ZipArchive();
            if ($zip->open($absoluteTarget, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
                foreach ($sourcePaths as $relativeSource) {
                    $abs = base_path($relativeSource);
                    if (is_file($abs)) {
                        $zip->addFile($abs, basename($abs));
                    }
                }
                $zip->addFromString('README.txt', "Dynamic Real Estate Media — Demo Delivery Package\n");
                $zip->close();
            }
        } else {
            Storage::disk('public')->put($storageRelativePath, 'Dynamic Real Estate Media Demo Archive');
        }

        return is_file($absoluteTarget) ? (int) filesize($absoluteTarget) : 0;
    }
}
