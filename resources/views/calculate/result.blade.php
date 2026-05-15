<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Result | Payroll Calculator</title>

    @vite('resources/css/app.css')

    @php
        $empName = $data["name"];
        $hrWage = $data["wage"];
        $hrsWorked = $data["hours"];
        $exemptions = $data["exemptions"];
        $mStatus = $data["status"];
        $prevPay = $data["prevPay"];

        // Gross pay & OT
        if ($hrsWorked <= 40) {
            $pay = $hrsWorked * $hrWage;
        } else {
            $pay = 40 * $hrWage + ($hrsWorked - 40) * 1.5 * $hrWage;
        }

        $totalPay = $prevPay + $pay;

        // FICA taxes
        $socialSecurity = 0;

        if ($totalPay <= 90000) {
            $socialSecurity = 0.062 * $pay;
        } elseif ($prevPay < 90000) {
            $socialSecurity = 0.062 * (90000 - $prevPay);
        }

        $medicare = 0.0145 * $pay;
        $sum = $socialSecurity + $medicare;
        $ficaTax = round($sum, 2);

        // Federal income tax
        $adjPay = $pay - (61.54 * $exemptions);
        $tax = 0;

        if ($data["status"] == "S" || $data["status"] == "s") {
            if ($adjPay > 0 && $adjPay <= 51) {
                $tax = 0;
            } else if ($adjPay > 51 && $adjPay <= 188) {
                $tax = 0.10 * ($adjPay - 51); 
            } else if ($adjPay > 188 && $adjPay <= 606) {
                $tax = 13.70 + (0.15 * ($adjPay - 188)); 
            } else if ($adjPay > 606 && $adjPay <= 1341) {
                $tax = 76.40 + (0.25 * ($adjPay - 606)); 
            } else if ($adjPay > 1341 && $adjPay <= 2922) {
                $tax = 260.15 + (0.28 * ($adjPay - 1341)); 
            } else if ($adjPay > 2922 && $adjPay <= 6313) {
                $tax = 702.83 + (0.33 * ($adjPay - 2922)); 
            } else if ($adjPay > 6313) {
                $tax = 1821.86 + (0.35 * ($adjPay - 6313)); 
            }
        }

        if ($data["status"] == "M" || $data["status"] == "m") {
            if ($adjPay > 0 && $adjPay <= 154) {
                $tax = 0;
            } else if ($adjPay > 154 && $adjPay <= 435) {
                $tax = 0.10 * ($adjPay - 154); 
            } else if ($adjPay > 435 && $adjPay <= 1273) {
                $tax = 28.10 + (0.15 * ($adjPay - 435)); 
            } else if ($adjPay > 1273 && $adjPay <= 2322) {
                $tax = 153.80 + (0.25 * ($adjPay - 1273)); 
            } else if ($adjPay > 2322 && $adjPay <= 3646) {
                $tax = 416.05 + (0.28 * ($adjPay - 2322)); 
            } else if ($adjPay > 3646 && $adjPay <= 6409) {
                $tax = 786.77 + (0.33 * ($adjPay - 3646)); 
            } else if ($adjPay > 6409) {
                $tax = 1698.56 + (0.35 * ($adjPay - 6409)); 
            }
        }

        // Federal (Manual)
        $fedTax = $tax;

        // Net pay
        $check = $pay - $ficaTax - $fedTax;
    @endphp
</head>
<body>
    <div class="flex items-center justify-center min-h-screen">
        <div class="w-full max-w-xl bg-gray-800 p-8 rounded-2xl shadow-lg space-y-6 border-gray-700">
            <div class="space-y-4 mt-4">
                <div class="flex justify-between border-b border-gray-700 pb-2">
                    <span class="text-gray-400">Employee</span>
                    <span class="text-gray-200 font-medium">{{ $empName }}</span>
                </div>

                <div class="flex justify-between border-b border-gray-700 pb-2">
                    <span class="text-gray-400">Current Earnings</span>
                    <span class="text-gray-200">${{ number_format($pay, 2) }}</span>
                </div>

                <div class="flex justify-between border-b border-gray-700 pb-2">
                    <span class="text-gray-400">Year-To-Date Earnings</span>
                    <span class="text-gray-200">${{ number_format($totalPay, 2) }}</span>
                </div>

                <div class="flex justify-between border-b border-gray-700 pb-2">
                    <span class="text-gray-400">FICA Taxes</span>
                    <span class="text-gray-200">${{ number_format($ficaTax, 2) }}</span>
                </div>

                <div class="flex justify-between border-b border-gray-700 pb-2">
                    <span class="text-gray-400">Withholding Tax</span>
                    <span class="text-gray-200">${{ number_format($fedTax, 2) }}</span>
                </div>

                <div class="flex justify-between pt-2 text-lg font-semibold">
                    <span class="text-green-400">Net Pay</span>
                    <span class="text-green-300">${{ number_format($check, 2) }}</span>
                </div>
            </div>

            <a href="{{ route('calculate.form') }}" class="w-full block text-center bg-indigo-600 hover:bg-indigo-700 transition-colors py-2 rounded-lg text-white font-medium mt-6"> Return to Form</a>
        </div>
    </div>
</body>
</html>