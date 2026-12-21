<?php

namespace App\Twig\Extension;

use App\Entity\Company;
use App\Repository\DemoRequestRepository;
use App\Service\CompanyService;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/**
 * Funzioni Twig applicative.
 * current_company(): l'agenzia (Company) dell'utente dello staff collegato, null altrove.
 * pending_demo_requests(): contatore dell'allarme 6.1.1 per il badge nel menu admin.
 * storage_usage(): spazio della licenza dell'agenzia corrente (CompanyService::getStorageUsage()),
 * null fuori dall'area agenzia; calcolato una volta per richiesta (titolo pagina e modale).
 */
class AppExtension extends AbstractExtension
{
    /** @var array<string, mixed>|false|null false = non ancora calcolato */
    private array|false|null $storageUsage = false;

    public function __construct(
        private readonly CompanyService $companyService,
        private readonly DemoRequestRepository $demoRequests,
    ) {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('current_company', $this->currentCompany(...)),
            new TwigFunction('pending_demo_requests', $this->pendingDemoRequests(...)),
            new TwigFunction('storage_usage', $this->storageUsage(...)),
        ];
    }

    public function currentCompany(): ?Company
    {
        return $this->companyService->getCurrentCompany();
    }

    /** @return array{usedMb: float, quotaMb: int, freeMb: float, usedPercent: float}|null */
    public function storageUsage(): ?array
    {
        if (false === $this->storageUsage) {
            $company = $this->companyService->getCurrentCompany();
            $this->storageUsage = $company ? $this->companyService->getStorageUsage($company) : null;
        }

        return $this->storageUsage;
    }

    public function pendingDemoRequests(): int
    {
        return $this->demoRequests->countPending();
    }
}
