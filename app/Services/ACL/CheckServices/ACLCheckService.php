<?php

declare(strict_types=1);

namespace App\Services\ACL\CheckServices;

class ACLCheckService
{
    public function __construct(
        private readonly ACLCategoriesCheckService $categoriesCheckService,
        private readonly ACLAdminsCheckService $adminsCheckService,
        private readonly ACLNotificationsCheckService $notificationsCheckService,
        private readonly ACLPostsCheckService $postsCheckService,
        private readonly ACLProfilesCheckService $profilesCheckService,
        private readonly ACLTicketsCheckService $ticketsCheckService,
        private readonly ACLOptionsCheckService $optionsCheckService,
        private readonly ACLSettingsCheckService $settingsCheckService,
        private readonly ACLVariablesCheckService $variablesCheckService,
        private readonly ACLAvatarCheckService $avatarCheckService,
        private readonly ACLStatisticCheckService $statisticCheckService,
        private readonly ACLContestCheckService $contestCheckService,
        private readonly ACLTestimonialService $testimonialService,
        private readonly ACLComplaintCheckService $complaintService,
        private readonly ACLReportCheckService $reportServiceService,
        private readonly ACLUserStatisticCheckService $userStatisticServiceService,
        private readonly ACLChangeWalletCheckService $changeWalletCheckService,
        private readonly ACLContentCheckService $contentCheckService,
        private readonly ACLSmartContractCheckService $smartContractService,
        private readonly ACLForceCoinCheckService $forceCoinCheckService,
        private readonly ACLFaqCheckService $faqCheckService,
    ) {
    }

    public function categories(): ACLCategoriesCheckService
    {
        return $this->categoriesCheckService;
    }

    public function admins(): ACLAdminsCheckService
    {
        return $this->adminsCheckService;
    }

    public function notifications(): ACLNotificationsCheckService
    {
        return $this->notificationsCheckService;
    }

    public function posts(): ACLPostsCheckService
    {
        return $this->postsCheckService;
    }

    public function profiles(): ACLProfilesCheckService
    {
        return $this->profilesCheckService;
    }

    public function tickets(): ACLTicketsCheckService
    {
        return $this->ticketsCheckService;
    }

    public function testimonials(): ACLTestimonialService
    {
        return $this->testimonialService;
    }

    public function options(): ACLOptionsCheckService
    {
        return $this->optionsCheckService;
    }

    public function settings(): ACLSettingsCheckService
    {
        return $this->settingsCheckService;
    }

    public function variables(): ACLVariablesCheckService
    {
        return $this->variablesCheckService;
    }

    public function avatar(): ACLAvatarCheckService
    {
        return $this->avatarCheckService;
    }

    public function statistics(): ACLStatisticCheckService
    {
        return $this->statisticCheckService;
    }

    public function contest(): ACLContestCheckService
    {
        return $this->contestCheckService;
    }

    public function complaint(): ACLComplaintCheckService
    {
        return $this->complaintService;
    }

    public function report(): ACLReportCheckService
    {
        return $this->reportServiceService;
    }

    public function user_statistic(): ACLUserStatisticCheckService
    {
        return $this->userStatisticServiceService;
    }

    public function change_wallet(): ACLChangeWalletCheckService
    {
        return $this->changeWalletCheckService;
    }

    public function content(): ACLContentCheckService
    {
        return $this->contentCheckService;
    }
    public function forceCoin(): ACLForceCoinCheckService
    {
        return $this->forceCoinCheckService;
    }

    public function smart_contracts(): ACLSmartContractCheckService
    {
        return $this->smartContractService;
    }

    public function faq(): ACLFaqCheckService
    {
        return $this->faqCheckService;
    }
}
