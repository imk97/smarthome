<?php

// it will reflet to TuyaClient class because this function use in multiple places
function formatPOST($val=null)
{
    if ($val === "schedule") {
        return [
            "alias_name" => "test",
            "time" => "22:38",
            "timezone_id" => "Asia/Kuala_Lumpur",
            // "date" => "",
            // "loops" => "",
            "functions" => [
                [
                    "code" => "switch_1",
                    "value" => true
                ],
                [
                    "code" => "countdown_1",
                    "value" => 5
                ]
            ],
            "category" => "Scheduled Task Test"
        ];
    } else {
        return [
            "commands" => [
                [
                    "code" => "switch_1",
                    "value" => true
                ],
                [
                    "code" => "countdown_1",
                    "value" => 5
                ]
            ]
        ];
    }
}
