var app = angular.module("UploadEmployeesApp", []);

var uploadEmployeesCtrlr = function($scope, $http, $window){

    var company_ID = $window.sessionStorage.getItem('companyID');

    if (company_ID > ''){

        $scope.companyID = company_ID;

    } else {

        window.location.href = '../Login.html';

    }   // else (company_ID > '')

    
    $scope.Form_Post_URL = function(){

        return "../../php/Employees.php?companyID=" + $scope.companyID;

    }   // $scope.Form_Post_URL()

}   // uploadVendorsCtrlr()

app.controller("UploadEmployeesCtrlr", uploadEmployeesCtrlr);
