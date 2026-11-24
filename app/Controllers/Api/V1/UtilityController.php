<?php

namespace App\Controllers\Api\V1;

use App\Controllers\Api\BaseApiController;

class UtilityController extends BaseApiController
{
    /**
     * GET /api/v1/utilities/panjika/today
     * GET /api/v1/utilities/panjika?date=YYYY-MM-DD
     */
    public function panjika()
    {
        $lang = $this->getLanguage();
        $date = $this->request->getGet('date') ?: date('Y-m-d');

        $db = \Config\Database::connect();
        $row = $db->table('panjika_entries')->where('entry_date', $date)->get()->getRowArray();

        if (!$row) {
            // Fallback to most recent panjika entry
            $row = $db->table('panjika_entries')->orderBy('entry_date', 'DESC')->get()->getRowArray();
        }

        if (!$row) {
            return $this->respondError('No Panjika data available for this date', 404);
        }

        $row['amrita_yoga_periods'] = json_decode($row['amrita_yoga_periods'] ?? '[]', true);

        $row = $this->formatBilingualRow($row, [
            'bengali_month', 'tithi', 'nakshatra', 'yoga', 'karana', 'puja_muhurat'
        ], $lang);

        return $this->respondSuccess($row, 'Panjika data loaded');
    }

    /**
     * GET /api/v1/utilities/horoscope/today
     * GET /api/v1/utilities/horoscope?date=YYYY-MM-DD&rashi=mesh
     */
    public function horoscope()
    {
        $lang = $this->getLanguage();
        $date = $this->request->getGet('date') ?: date('Y-m-d');
        $rashi = $this->request->getGet('rashi');

        $db = \Config\Database::connect();
        $builder = $db->table('horoscope_entries')->where('entry_date', $date);

        if ($rashi) {
            $builder->where('rashi_slug', $rashi);
        }

        $rows = $builder->get()->getResultArray();
        if (empty($rows)) {
            // Fallback to latest available
            $builder = $db->table('horoscope_entries')->orderBy('entry_date', 'DESC');
            if ($rashi) {
                $builder->where('rashi_slug', $rashi);
            } else {
                $builder->limit(12);
            }
            $rows = $builder->get()->getResultArray();
        }

        $rows = $this->formatBilingualRows($rows, [
            'rashi_name', 'general_prediction', 'career', 'health', 'lucky_color'
        ], $lang);

        return $this->respondSuccess($rashi ? ($rows[0] ?? null) : $rows, 'Horoscope predictions loaded');
    }

    /**
     * GET /api/v1/utilities/calendar/:year/:month
     * Returns Bengali calendar events and major puja festivals
     */
    public function calendar($year = null, $month = null)
    {
        $lang = $this->getLanguage();
        $year  = $year ?: date('Y');
        $month = $month ? str_pad($month, 2, '0', STR_PAD_LEFT) : date('m');

        $startDate = "{$year}-{$month}-01";
        $endDate   = date('Y-m-t', strtotime($startDate));

        $db = \Config\Database::connect();
        $events = $db->table('bengali_calendar_events')
            ->where('event_date >=', $startDate)
            ->where('event_date <=', $endDate)
            ->orderBy('event_date', 'ASC')
            ->get()
            ->getResultArray();

        $events = $this->formatBilingualRows($events, ['bengali_date_str', 'title', 'description'], $lang);

        return $this->respondSuccess([
            'year'   => (int)$year,
            'month'  => (int)$month,
            'count'  => count($events),
            'events' => $events,
        ], 'Calendar events loaded');
    }
}
