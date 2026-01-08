<?php
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$website = trim($_POST['website'] ?? '');
$phone = trim($_POST['phone'] ?? '');

$isValid = true;
$messages = [];


if (!preg_match("/^(?=(?:.*[A-Za-z]){4,})[A-Za-z]+(?: [A-Za-z]+)*$/", $name) || preg_match("/\s{2,}/", $name) || preg_match('/(.)\1{2,}/', $name)) {
    $messages[] = "Invalid Name";
    $isValid = false; 
}


if (!empty($email)) {
    if (preg_match("/^([a-z0-9.]{6,30})@([a-z0-9.-]+\.[a-z]{2,})$/", $email, $match)) {
        $localPart = $match[1];
        $domain = strtolower($match[2]);

        if (preg_match("/(^\.|\.\.|\.@$|@$)/", $email) || preg_match("/(^\.|\.$)/", $localPart)) {
            $messages[] = "Invalid Email Username";
            $isValid = false;
        }

        $validEmailDomains = [
            "gmail.com", "yahoo.com", "outlook.com", "hotmail.com",
            "icloud.com", "protonmail.com", "edu.ph", "gov.ph",
            "lu.edu.ph", "student.lu.edu.ph", "business.org"
        ];

        $isDomainValid = false;
        foreach ($validEmailDomains as $validDomain) {
            if (str_ends_with($domain, $validDomain)) {
                $isDomainValid = true;
                break;
            }
        }

        if (!$isDomainValid) {
            $messages[] = "Invalid Email Domain — must use a real provider (EXAMPLE: Gmail, Yahoo, Outlook)";
            $isValid = false;
        }

    } else {
        $messages[] = "Invalid Email Format";
        $isValid = false;
    }
} else {
    $messages[] = "Email field cannot be empty";
    $isValid = false;
}

if (!empty($website)) {
    $checkUrl = preg_match('#^https?://#i', $website) ? $website : "http://$website";

    if (!filter_var($checkUrl, FILTER_VALIDATE_URL)) {
        $messages[] = "Invalid Website Format";
        $isValid = false;
    } else {
        
        $ch = curl_init($checkUrl);
        curl_setopt($ch, CURLOPT_NOBODY, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Website Validator)');
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_errno($ch);
        curl_close($ch);

        
        if ($curlError !== 0 || $httpCode == 0 || $httpCode >= 400) {
            $ch = curl_init($checkUrl);
            curl_setopt($ch, CURLOPT_NOBODY, false);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
            curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Website Validator)');
            curl_setopt($ch, CURLOPT_RANGE, '0-1024'); // only get first KB
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
            curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_errno($ch);
            curl_close($ch);
        }

        if ($curlError !== 0 || $httpCode == 0 || $httpCode >= 400) {
            $messages[] = "Website not reachable or does not exist";
            $isValid = false;
        }
    }
} else {
    $messages[] = "Website field cannot be empty";
    $isValid = false;
}


if (!empty($phone)) {
    if (preg_match("/^(09|\+639)\d{9}$/", $phone)) {
        $normalized = preg_replace("/^\+63/", "0", $phone);
        $digits = preg_replace('/\D/', '', $normalized);

        if (preg_match('/(\d)\1{4,}/', $digits) || preg_match_all('/(\d)/', $digits, $matches) && max(array_count_values($matches[1])) >= 6) {
            $messages[] = "Invalid Phone Number";
            $isValid = false;
        }
    } else {
        $messages[] = "Invalid Phone Format (PH FORMAT ONLY 09XXXXXXXXX or +639XXXXXXXXX)";
        $isValid = false;
    }
} else {
    $messages[] = "Phone field cannot be empty";
    $isValid = false;
}


if ($isValid) {
    $output = "Valid Input!\n\nName: $name\nEmail: $email\nWebsite: $website\nPhone: $phone";
    $color = "green";
} else {
    $output = "Invalid field(s):\n" . implode("\n", $messages);
    $color = "red";
}

header("Location: index.php?output=" . urlencode($output) . "&color=" . urlencode($color) . "&name=" . urlencode($name) . "&email=" . urlencode($email) . "&website=" . urlencode($website) . "&phone=" . urlencode($phone));
exit;
?>
