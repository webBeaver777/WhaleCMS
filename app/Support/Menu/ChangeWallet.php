<?php

namespace App\Support\Menu;

class ChangeWallet extends BaseMenu
{
    public static function render($activePage): ?array
    {
        if (self::getACL()->change_wallet()->isAllowChangeWalletView(self::getCurrentUser())) {
            return [
                'active' => $activePage === 'change-wallet.index' || $activePage === 'change-wallet.appeal.index',
                'icon' => 'tim-icons icon-money-coins',
                'name' => 'Change wallet',
                'link' => route('change-wallet.index'),
                'badge' => null,
                'items' => [
                    [
                        'active' => $activePage === 'change-wallet.index',
                        'name' => 'Заявки на смену',
                        'link' => route('change-wallet.index'),
                    ],
                    [
                        'active' => $activePage === 'change-wallet.appeal.index',
                        'name' => 'Аппеляции',
                        'link' => route('change-wallet.appeal.index'),
                    ],
                ],
            ];
        }

        return null;
    }
}
