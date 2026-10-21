<?php
class Ga4ReleaseChecker
{
    public static function check()
    {
        $result = array('checked_at' => time(), 'error' => true);
        if (!function_exists('curl_init')) {
            return $result;
        }
        $curl = curl_init('https://api.github.com/repos/JOO-INTERNET-MEDIA-LTD/jooim_ga4_v2/releases/latest');
        $body = '';
        curl_setopt_array($curl, array(CURLOPT_FOLLOWLOCATION => false, CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_TIMEOUT => 8, CURLOPT_SSL_VERIFYPEER => true, CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_USERAGENT => 'Joobox-GA4-Update-Check', CURLOPT_HTTPHEADER => array('Accept: application/vnd.github+json'),
            CURLOPT_WRITEFUNCTION => function ($handle, $chunk) use (&$body) {
                if (strlen($body) + strlen($chunk) > 262144) {
                    return 0;
                }
                $body .= $chunk;
                return strlen($chunk);
            }));
        $ok = curl_exec($curl);
        $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        if ($ok && $status === 404) {
            return array('checked_at' => $result['checked_at'], 'error' => false, 'status' => 'none');
        }
        if (!$ok || $status !== 200) {
            return $result;
        }
        return self::parse($body, $result['checked_at']);
    }

    public static function parse($body, $checkedAt)
    {
        $data = json_decode($body, true);
        $result = array('checked_at' => $checkedAt, 'error' => true);
        if (!is_array($data) || !empty($data['draft']) || !empty($data['prerelease'])
            || !isset($data['tag_name']) || !is_string($data['tag_name'])
            || !preg_match('/^v?(\d+\.\d+\.\d+)$/D', $data['tag_name'], $match)) {
            return $result;
        }
        // An automatic source archive does not constitute an installable module release.
        $expected = 'jooim_ga4_v2-v' . $match[1] . '.zip';
        $assets = isset($data['assets']) && is_array($data['assets']) ? $data['assets'] : [];
        $names = array_column($assets,'name');
        if (!in_array($expected . '.sha256',$names,true)) return ['checked_at'=>$checkedAt,'error'=>true,'version'=>$match[1],'status'=>'source_only'];
        foreach (isset($data['assets']) && is_array($data['assets']) ? $data['assets'] : array() as $asset) {
            if (isset($asset['name']) && $asset['name'] === $expected) {
                return array('checked_at' => $checkedAt, 'error' => false, 'version' => $match[1]);
            }
        }
        return $result;
    }
}
