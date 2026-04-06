<?php

namespace App\Services;

use Illuminate\Support\Str;

class WebsiteAssistantDeterministicResponder
{
    public function answer(string $query, string $language = 'en'): ?string
    {
        $normalized = mb_strtolower(trim($query));
        if ($normalized === '') {
            return null;
        }

        if ($this->containsAny($normalized, ['about this website', 'about your website', 'about your company', 'about your business', 'tell me about this website', 'tell me about your company', 'what is this website', 'what can this website do', 'details about this website'])) {
            return $this->websiteOverview($language);
        }

        if ($this->containsAny($normalized, ['services', 'what services', 'what do you offer', 'offer'])) {
            return $this->servicesAnswer($language);
        }

        if ($this->containsAny($normalized, ['turnaround', 'delivery time', 'how fast', 'how quickly', 'when can you deliver'])) {
            return $this->turnaroundAnswer($language);
        }

        if ($this->containsAny($normalized, ['service area', 'where do you serve', 'coverage area', 'location coverage', 'what area'])) {
            return $this->serviceAreaAnswer($language);
        }

        if ($this->containsAny($normalized, ['package builder', 'build package', 'custom package', 'forfait', 'package'])) {
            return $this->packageBuilderAnswer($language);
        }

        if ($this->containsAny($normalized, ['pricing', 'price', 'cost', 'quote'])) {
            return $this->pricingAnswer($language);
        }

        if ($this->containsAny($normalized, ['book', 'booking', 'reservation', 'request service', 'how to book'])) {
            return $this->bookingAnswer($language);
        }

        if ($this->containsAny($normalized, ['refund', 'cancellation', 'cancel', 'payment terms'])) {
            return $this->policyFallbackAnswer($language);
        }

        return null;
    }

    private function websiteOverview(string $language): string
    {
        $company = (string) config('branding.name', config('app.name', 'Dynamic Real Estate Media'));
        $positioning = (string) config('branding.positioning', 'Professional real estate media production for modern property marketing teams.');
        $serviceArea = (string) config('branding.service_area', 'your target market');
        $services = (array) config('branding.services', []);
        $serviceList = implode(', ', array_slice($services, 0, 5));

        if ($language === 'fr') {
            return sprintf(
                "%s est une plateforme de medias immobiliers et de gestion client. %s Nous desservons %s et proposons notamment: %s.\n\nJe peux aussi vous aider avec les services, les delais, la tarification estimative, ou la reservation.",
                $company,
                $positioning,
                $serviceArea,
                $serviceList !== '' ? $serviceList : 'photo, video, drone, plans, et reseaux sociaux'
            );
        }

        return sprintf(
            "%s is a real estate media and client-management platform. %s We serve %s and offer services such as %s.\n\nI can also help with services, turnaround, estimate guidance, or booking next steps.",
            $company,
            $positioning,
            $serviceArea,
            $serviceList !== '' ? $serviceList : 'photo, video, drone, floor plans, and social media content'
        );
    }

    private function servicesAnswer(string $language): string
    {
        $services = (array) config('branding.services', []);
        $serviceList = implode(', ', $services);

        if ($language === 'fr') {
            return 'Voici les services principaux disponibles: ' . ($serviceList !== '' ? $serviceList : 'photo, video, drone, plans, et contenu reseaux sociaux') . ".\n\nSi vous me dites le type de propriete et vos objectifs, je peux recommander la meilleure combinaison.";
        }

        return 'The main services available are: ' . ($serviceList !== '' ? $serviceList : 'photo, video, drone, floor plans, and social media content') . ".\n\nIf you tell me the property type and goal, I can recommend the best-fit combination.";
    }

    private function turnaroundAnswer(string $language): string
    {
        $photos = (string) config('branding.turnaround.photos', '24-48 hours');
        $video = (string) config('branding.turnaround.video', 'Around 72 hours');

        if ($language === 'fr') {
            return "Le delai habituel est d environ {$photos} pour les photos et {$video} pour la video. Les prises de vue drone dependent aussi des conditions meteo et de vol.\n\nSi vous avez une echeance precise, je peux vous orienter vers la meilleure option.";
        }

        return "Typical turnaround is about {$photos} for photos and {$video} for video. Drone capture also depends on weather and safe flight conditions.\n\nIf you have a specific deadline, I can point you toward the best-fit option.";
    }

    private function serviceAreaAnswer(string $language): string
    {
        $serviceArea = (string) config('branding.service_area', 'your target market');
        $specialCase = (string) data_get(config('product_knowledge.website', []), 'service_area.special_cases', 'Expanded coverage can be discussed case by case.');

        if ($language === 'fr') {
            return "La zone principale de service est {$serviceArea}. {$specialCase}\n\nSi vous me donnez la localisation du bien, je peux vous dire si cela semble correspondre.";
        }

        return "The primary service area is {$serviceArea}. {$specialCase}\n\nIf you share the property location, I can tell you whether it looks like a fit.";
    }

    private function packageBuilderAnswer(string $language): string
    {
        if ($language === 'fr') {
            return "Le configurateur permet soit de choisir un forfait predefini, soit de creer une combinaison sur mesure. En general, on avance dans cet ordre: type de propriete, services, quantites ou options, puis estimation.\n\nSi vous voulez, donnez-moi le type de bien et les services souhaites, et je vous guide etape par etape.";
        }

        return "The package builder supports both preset packages and custom combinations. The usual flow is: listing type, services, quantity or option details, then an estimate preview.\n\nIf you want, tell me the property type and the services you want, and I will guide you step by step.";
    }

    private function pricingAnswer(string $language): string
    {
        $pricingRules = (array) data_get(config('product_knowledge.website', []), 'pricing_rules', []);
        $firstRule = trim((string) ($pricingRules[0] ?? 'Preset packages have fixed totals, while custom pricing depends on selected services and listing details.'));
        $secondRule = trim((string) ($pricingRules[1] ?? 'Custom package estimates depend on listing type, selected services, quantities, and add-ons.'));

        if ($language === 'fr') {
            return $firstRule . ' ' . $secondRule . "\n\nSi vous me dites le type de propriete et les services souhaites, je peux vous orienter vers une estimation plus precise.";
        }

        return $firstRule . ' ' . $secondRule . "\n\nIf you tell me the property type and the services you want, I can guide you toward a more specific estimate.";
    }

    private function bookingAnswer(string $language): string
    {
        $bookingFlow = (array) data_get(config('product_knowledge.website', []), 'booking_flow', []);
        $summary = implode(' ', array_slice($bookingFlow, 0, 2));

        if ($language === 'fr') {
            return ($summary !== '' ? $summary . ' ' : '') . "Pour avancer rapidement, partagez votre nom, email, localisation, type de service, et delai.\n\nJe peux vous aider a preparer la demande directement ici.";
        }

        return ($summary !== '' ? $summary . ' ' : '') . "To move quickly, share your name, email, location, service type, and timeline.\n\nI can help you prepare the request directly here.";
    }

    private function policyFallbackAnswer(string $language): string
    {
        $fallback = (string) data_get(config('product_knowledge.website', []), 'policy_fallback_reply', 'For cancellation, refund, or custom payment-term questions, please contact our team directly by email or phone.');

        if ($language === 'fr') {
            return Str::replace('please contact our team directly by email or phone', 'veuillez contacter directement notre equipe par email ou telephone', $fallback);
        }

        return $fallback;
    }

    /**
     * @param array<int,string> $needles
     */
    private function containsAny(string $haystack, array $needles): bool
    {
        foreach ($needles as $needle) {
            if ($needle !== '' && str_contains($haystack, $needle)) {
                return true;
            }
        }

        return false;
    }
}
