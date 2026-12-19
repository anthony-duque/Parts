app.config(['$routeProvider', '$locationProvider',

function($routeProvider, $locationProvider) {

    $locationProvider.hashPrefix('');

    $routeProvider

        .when('/admin', {
            templateUrl : './html/admin/index.html',
            title       : 'Admin Menu'
        })
    
        .when('/upload-xml', {
            templateUrl : './html/admin/Upload_XML_Extracts.html',
            title       : 'Upload XML Extracts'
        })

        .when('/upload-vendors', {
            templateUrl : './html/admin/Upload_Vendors.html',
            title       : 'Upload Vendors'
        })

        .when('/upload-employees', {
            templateUrl : './html/admin/Upload_Employees.html',
            title       : 'Upload Employees'
        })

        .when('/define-stages', {
            templateUrl : './html/admin/Define_Shop_Stages.html',
            title       : 'Define Shop Stages'
        })

        .when('/stage', {
            templateUrl : './html/Stage.html',
            title       : 'Stage'
        })

        .when('/production', {        
            templateUrl : './html/Production.html',
            title       : 'Production'
        })

        .when('/deliveries', {
            templateUrl : './html/Deliveries.html',
            title       : 'Deliveries'
        })

        .when('/parts-search', {
            templateUrl : './html/Parts_Search.html',
            title       : 'Parts Search'
        })

        .when('/materials', {
                templateUrl : './html/Order_Materials.html',
                title       : 'Order Materials'
        })

        .when('/return-forms', {
            templateUrl : './html/Return_Forms.html',
            title       : 'Return Forms'
        })
        
        .when('/follow-up', {
            templateUrl : './html/Follow_Up.html',
            title       : 'Follow-up Page'
        })

        .when('/vendors', {
            templateUrl : './html/Vendors.html',
            title       : 'Vendors List'
        })

        .when('/phpinfo', {
            templateUrl : './php/phpInfo.php',
            title       : 'PHP Info'
        })

        .otherwise({ redirectTo: '/stage' });

        $locationProvider.html5Mode(true);

    }   // function()


]);     // myApp.config()
