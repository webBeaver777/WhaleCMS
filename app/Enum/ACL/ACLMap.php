<?php

declare(strict_types=1);

namespace App\Enum\ACL;

class ACLMap
{
    /** APP SECTIONS */
    public const APP_SECTION_APPLICATION = 'application';

    /** GROUP SECTIONS */
    public const GROUP_CATEGORY = 'category';

    public const GROUP_NOTIFICATION = 'notification';

    public const GROUP_OPTION = 'option';

    public const GROUP_POST = 'post';

    public const GROUP_PROFILE = 'profile';

    public const GROUP_SETTING = 'setting';

    public const GROUP_TICKET = 'ticket';

    public const GROUP_USER = 'user';

    public const GROUP_VARIABLE = 'variable';

    public const GROUP_ADMIN = 'admin';

    public const GROUP_STATISTIC = 'statistic';

    public const GROUP_AVATAR = 'avatar';

    public const GROUP_CONTEST = 'contest';

    public const GROUP_TESTIMONIAL = 'testimonial';

    public const GROUP_REPORT = 'report';

    public const GROUP_USER_STATISTIC = 'user_statistic';

    public const GROUP_CHANGE_WALLET = 'change_wallet';

    public const GROUP_CONTENT = 'content';
    public const GROUP_FORCE_COIN = 'force_coin';
    public const GROUP_FAQ = 'faq';

    public const ALL_GROUPS = [
        self::GROUP_CATEGORY,
        self::GROUP_NOTIFICATION,
        self::GROUP_OPTION,
        self::GROUP_POST,
        self::GROUP_PROFILE,
        self::GROUP_SETTING,
        self::GROUP_TICKET,
        self::GROUP_USER,
        self::GROUP_VARIABLE,
        self::GROUP_ADMIN,
        self::GROUP_AVATAR,
        self::GROUP_STATISTIC,
        self::GROUP_CONTEST,
        self::GROUP_TESTIMONIAL,
        self::GROUP_REPORT,
        self::GROUP_USER_STATISTIC,
        self::GROUP_CHANGE_WALLET,
        self::GROUP_CONTENT,
        self::GROUP_FAQ,
    ];

    /** ACTION */
    public const ACTION_VIEW = 'view';

    public const ACTION_STORE = 'store';

    public const ACTION_EDIT = 'edit';

    public const ACTION_DELETE = 'delete';

    public const ACTION_REFRESH = 'refresh'; // ? mayby this is not need

    public const ALL_ACTIONS = [
        self::ACTION_VIEW,
        self::ACTION_STORE,
        self::ACTION_EDIT,
        self::ACTION_DELETE,
    ];

    public const ALL_ACTION = [
        self::ACTION_VIEW,
        self::ACTION_STORE,
        self::ACTION_EDIT,
        self::ACTION_DELETE,
        self::ACTION_REFRESH,
    ];

    /** ACTION TYPES */
    public const TYPE_CRUD = 'crud';

    public const TYPE_SPECIAL = 'special';

    public const ALL_TYPES = [
        self::TYPE_CRUD,
        self::TYPE_SPECIAL,
    ];

    public const CATEGORIES_LIST = 'categoryList';

    public const NOTIFICATIONS_LIST = 'notificationList';

    public const OPTION = 'option';

    public const POSTS_LIST = 'post';

    public const PROFILE = 'profile';

    public const SETTING = 'setting';

    public const TICKET = 'ticket';

    public const USER = 'user';

    public const VARIABLE = 'variable';

    public const ADMIN = 'admin';

    public const STATISTIC = 'statistic';

    public const AVATAR = 'avatar';

    public const CONTEST = 'contest';

    public const TESTIMONIAL = 'testimonial';

    public const REPORT = 'report';

    public const USER_STATISTIC = 'user_statistic';

    public const CHANGE_WALLET = 'change_wallet';

    public const CONTENT = 'content';

    public const FORCE_COIN = 'force_coin';
    public const FAQ = 'faq';

    public const ALL_NAMES = [
        self::CATEGORIES_LIST,
        self::NOTIFICATIONS_LIST,
        self::OPTION,
        self::POSTS_LIST,
        self::PROFILE,
        self::SETTING,
        self::TICKET,
        self::USER,
        self::VARIABLE,
        self::ADMIN,
        self::AVATAR,
        self::STATISTIC,
        self::CONTEST,
        self::TESTIMONIAL,
        self::REPORT,
        self::USER_STATISTIC,
        self::CHANGE_WALLET,
        self::CONTENT,
        self::FORCE_COIN,
        self::FAQ,
    ];

    public const CATEGORIES_ACL_MAP = [
        self::CATEGORIES_LIST => [
            self::TYPE_CRUD => [
                self::ACTION_VIEW => false,
                self::ACTION_STORE => false,
                self::ACTION_EDIT => false,
                self::ACTION_DELETE => false,
            ],
            self::TYPE_SPECIAL => [

            ],
        ],
    ];

    public const ADMINS_ACL_MAP = [
        self::ADMIN => [
            self::TYPE_CRUD => [
                self::ACTION_VIEW => false,
                self::ACTION_STORE => false,
                self::ACTION_EDIT => false,
                self::ACTION_DELETE => false,
            ],
            self::TYPE_SPECIAL => [

            ],
        ],
    ];

    public const POSTS_ACL_MAP = [
        self::POSTS_LIST => [
            self::TYPE_CRUD => [
                self::ACTION_VIEW => false,
                self::ACTION_STORE => false,
                self::ACTION_EDIT => false,
                self::ACTION_DELETE => false,
            ],
            self::TYPE_SPECIAL => [

            ],
        ],
    ];

    public const NOTIFICATINOS_ACL_MAP = [
        self::NOTIFICATIONS_LIST => [
            self::TYPE_CRUD => [
                self::ACTION_VIEW => false,
                self::ACTION_STORE => false,
                self::ACTION_EDIT => false,
                self::ACTION_DELETE => false,
            ],
            self::TYPE_SPECIAL => [

            ],
        ],
    ];

    public const AVATAR_ACL_MAP = [
        self::AVATAR => [
            self::TYPE_CRUD => [
                self::ACTION_VIEW => false,
                self::ACTION_EDIT => false,
            ],
            self::TYPE_SPECIAL => [

            ],
        ],
    ];

    public const TICKETS_ACL_MAP = [
        self::TICKET => [
            self::TYPE_CRUD => [
                self::ACTION_VIEW => false,
                self::ACTION_STORE => false,
                self::ACTION_EDIT => false,
                self::ACTION_DELETE => false,
            ],
            self::TYPE_SPECIAL => [

            ],
        ],
    ];

    public const OPTIONS_ACL_MAP = [
        self::OPTION => [
            self::TYPE_CRUD => [
                self::ACTION_VIEW => false,
                self::ACTION_STORE => false,
                self::ACTION_EDIT => false,
                self::ACTION_DELETE => false,
            ],
            self::TYPE_SPECIAL => [

            ],
        ],
    ];

    public const SETTING_ACL_MAP = [
        self::SETTING => [
            self::TYPE_CRUD => [
                self::ACTION_EDIT => false,
            ],
            self::TYPE_SPECIAL => [

            ],
        ],
    ];

    public const VARIABLE_ACL_MAP = [
        self::VARIABLE => [
            self::TYPE_CRUD => [
                self::ACTION_VIEW => false,
                self::ACTION_STORE => false,
                self::ACTION_EDIT => false,
                self::ACTION_DELETE => false,
            ],
            self::TYPE_SPECIAL => [

            ],
        ],
    ];

    public const STATISTIC_ACL_MAP = [
        self::STATISTIC => [
            self::TYPE_CRUD => [
                self::ACTION_VIEW => false,
            ],
            self::TYPE_SPECIAL => [

            ],
        ],
    ];

    public const CONTEST_ACL_MAP = [
        self::CONTEST => [
            self::TYPE_CRUD => [
                self::ACTION_VIEW => false,
                self::ACTION_STORE => false,
                self::ACTION_EDIT => false,
                self::ACTION_DELETE => false,
            ],
            self::TYPE_SPECIAL => [

            ],
        ],
    ];

    public const TESTIMONIAL_ACL_MAP = [
        self::TESTIMONIAL => [
            self::TYPE_CRUD => [
                self::ACTION_VIEW => false,
                self::ACTION_STORE => false,
                self::ACTION_EDIT => false,
                self::ACTION_DELETE => false,
            ],
            self::TYPE_SPECIAL => [

            ],
        ],
    ];

    public const REPORT_ACL_MAP = [
        self::REPORT => [
            self::TYPE_CRUD => [
                self::ACTION_VIEW => false,
                self::ACTION_STORE => false,
                self::ACTION_DELETE => false,
            ],
            self::TYPE_SPECIAL => [

            ],
        ],
    ];

    public const USER_STATISTIC_ACL_MAP = [
        self::USER_STATISTIC => [
            self::TYPE_CRUD => [
                self::ACTION_VIEW => false,
            ],
            self::TYPE_SPECIAL => [

            ],
        ],
    ];

    public const CHANGE_WALLET_ACL_MAP = [
        self::CHANGE_WALLET => [
            self::TYPE_CRUD => [
                self::ACTION_VIEW => false,
                self::ACTION_EDIT => false,
                self::ACTION_DELETE => false,
            ],
            self::TYPE_SPECIAL => [

            ],
        ],
    ];

    public const CONTENT_ACL_MAP = [
        self::CONTENT => [
            self::TYPE_CRUD => [
                self::ACTION_VIEW => false,
                self::ACTION_STORE => false,
                self::ACTION_EDIT => false,
                self::ACTION_DELETE => false,
            ],
            self::TYPE_SPECIAL => [

            ],
        ],
    ];

    public const FORCE_COIN_ACL_MAP = [
        self::FORCE_COIN => [
            self::TYPE_CRUD => [
                self::ACTION_VIEW => false,
                self::ACTION_STORE => false,
                self::ACTION_EDIT => false,
                self::ACTION_DELETE => false,
            ],
            self::TYPE_SPECIAL => [

            ],
        ],
    ];

    public const FAQ_ACL_MAP = [
        self::FAQ => [
            self::TYPE_CRUD => [
                self::ACTION_VIEW => false,
                self::ACTION_STORE => false,
                self::ACTION_EDIT => false,
                self::ACTION_DELETE => false,
            ],
            self::TYPE_SPECIAL => [
            ],
        ],
    ];

    public const ACL_MAP = [
        self::GROUP_CATEGORY => self::CATEGORIES_ACL_MAP,
        self::GROUP_ADMIN => self::ADMINS_ACL_MAP,
        self::GROUP_POST => self::POSTS_ACL_MAP,
        self::GROUP_NOTIFICATION => self::NOTIFICATINOS_ACL_MAP,
        self::GROUP_AVATAR => self::AVATAR_ACL_MAP,
        self::GROUP_TICKET => self::TICKETS_ACL_MAP,
        self::GROUP_OPTION => self::OPTIONS_ACL_MAP,
        self::GROUP_SETTING => self::SETTING_ACL_MAP,
        self::GROUP_VARIABLE => self::VARIABLE_ACL_MAP,
        self::GROUP_STATISTIC => self::STATISTIC_ACL_MAP,
        self::GROUP_CONTEST => self::CONTEST_ACL_MAP,
        self::GROUP_TESTIMONIAL => self::TESTIMONIAL_ACL_MAP,
        self::GROUP_REPORT => self::REPORT_ACL_MAP,
        self::GROUP_USER_STATISTIC => self::USER_STATISTIC_ACL_MAP,
        self::GROUP_CHANGE_WALLET => self::CHANGE_WALLET_ACL_MAP,
        self::GROUP_CONTENT => self::CONTENT_ACL_MAP,
        self::GROUP_FORCE_COIN => self::FORCE_COIN_ACL_MAP,
        self::GROUP_FAQ => self::FAQ_ACL_MAP,
    ];
}
