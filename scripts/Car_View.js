var app = angular.module("carViewModule", []);

var carViewCtrlr = function($scope, $http, utility, $window, $location) {

    var channel = new BroadcastChannel('company_sync');
    channel.onmessage = function(event) {
        if (event.data.action === 'REMOVE_COMPANY_ID') {
            $window.sessionStorage.removeItem('companyID');
            // Update your UI or redirect if needed
        }
    };
    
    $scope.companyID = $window.sessionStorage.getItem('companyID');

    if ($scope.companyID === null || $scope.companyID === undefined){
        $window.location.href = './Login.html';    
    }   // Kick user out to login page if companyID is not found in session storage

    $scope.showSublet = false;
        // get the value of ro num from the queryString
    var params = getQueryParams(window.location.href);

//    $scope.roNum = params.roNum;
//    $scope.locationID = params.locationID;
//    GetAllPartsForRO($scope.roNum, $scope.locationID);

    repairID = params.repairID;

    GetAllPartsForRO(repairID);
    GetUploadTimeStamp(repairID);

/////////////////////////////////////////////////////////////

    function GetAllPartsForRO(repairID)
    {
        $http.get('../php/Car_View.php?repairID=' + repairID)
              .then(handleSuccess)
              .catch(handleError);   // .then()
    }     // GetAllPartsForRO()


    $scope.GoBackToMainPage = function(){
        $window.close();
//        opener.location.reload();
    }


    $scope.sortField = "+received_quantity"; // initially sort list by received qty


    $scope.BG_SubletsStatus = function(subletList){

        var bgClass = "waitingForParts";

        if ((subletList == null) || (subletList.length == 0)){

            bgClass = "lightGreen";

        } else {

            var count_done = 0;

            subletList.forEach((sublet, i) => {
                if(sublet.received_quantity > 0){
                    ++count_done;
                }
            });

            switch (true) {

                case (count_done == 0):
                    bgClass = "whiteOnRed";
                    break;

                case (count_done == subletList.length):
                    bgClass = "lightGreen";
                    break;

                default:
                    break;
            }
        }

        return bgClass;
    }   // BG_SubletsStatus()


    $scope.SortParts = function(sortFld){
        $scope.sortField = utility.SortField(sortFld, $scope.sortField);
    }  // SortParts()


    $scope.ToggleColor = function(x, oddRowClass, evenRowClass){
        return utility.ToggleRows(x, oddRowClass, evenRowClass);
    }   // CheckParts()


    function getQueryParams(url) {

      const queryString = url.split('?')[1];
      const params = {};
      if (queryString) {
        queryString.split('&').forEach((param) => {
          const [key, value] = param.split('=');
          params[key] = decodeURIComponent(value);
        });
      }
      return params;
    }

    function handleSuccess(response)
    {
        if (response.data){
         console.log("Car Parts records fetched successfully!");
         console.log(response.data);  // uncomment for troubleshooting
         $scope.car = response.data;
        }
    }

    
    function handleError(response)
    {
        console.log("Car parts records not fetched.");
    }


    function GetUploadTimeStamp(repairID){

        $http.get('../php/Get_Upload_Time.php?repairID=' + repairID)
              .then(
                    function(response){
                        if (response.data){
                            console.log("Last Upload Time fetched successfully!");
                            console.log(response.data);

                            const last_update = new Date (response.data);
                            $scope.last_update = last_update.toLocaleString();
                        }
                    }
              )         // then()
              .catch(
                    function(response){
                        console.log("Last Upload Time not fetched.");
                    }
             );
    }    // GetUploadTimeStamp()

}

app.controller("carViewController", carViewCtrlr);
