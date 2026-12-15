<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
 * Reads data from the other modules and works out the report figures.
 * It only reads. It never changes another module's data.
 *
 * Table names follow the Phase 2 global ERD. If a module is not merged yet,
 * its table is missing and the figures from it count as zero (BR-R10).
 * If a teammate used other names, change the constants below.
 */
class ReportBuilder
{
    // Module 1: User Management
    private const CHILD_TABLE = 'child';

    private const CHILD_ID = 'cID';

    private const CHILD_PARENT = 'uID';

    private const CHILD_NAME = 'cName';

    private const CHILD_DOB = 'cDateOfBirth';

    // Module 2: Screening
    private const SCREENING_TABLE = 'screening_session';

    private const SCREENING_CHILD = 'cID';

    private const SCREENING_DATE = 'ssDateTime';

    private const SCREENING_STATUS = 'ssStatus';

    private const SCREENING_DONE = 'Completed';

    private const SCREENING_SCORE = 'ssScore';

    private const SCREENING_RISK = 'ssRiskLevel';

    // Module 5: Games (per child, from the global ERD)
    private const GAME_TABLE = 'game_session';

    private const GAME_CHILD = 'cID';

    private const GAME_DATE = 'gsDateTime';

    private const GAME_STARS = 'gsStars';

    // Module 5: Games (current Games branch, not linked to a child yet)
    private const GAME_RESULT_TABLE = 'game_results';

    /** BR-R08: figures for a Progress Report or Child Screening History. */
    public function childFigures(int $childId, string $from, string $to): array
    {
        $figures = [
            'cID' => $childId,
            'crTotalScreenings' => 0,
            'crLatestScore' => null,
            'crLatestRiskLevel' => null,
            'crTotalGameSessions' => 0,
            'crTotalStars' => 0,
        ];

        if ($this->hasScreenings()) {
            $screenings = $this->screenings($from, $to)->where(self::SCREENING_CHILD, $childId);
            $latest = (clone $screenings)->orderByDesc(self::SCREENING_DATE)->first();

            $figures['crTotalScreenings'] = (clone $screenings)->count();
            $figures['crLatestScore'] = $latest?->{self::SCREENING_SCORE};
            $figures['crLatestRiskLevel'] = $latest?->{self::SCREENING_RISK};
        }

        if (Schema::hasTable(self::GAME_TABLE)) {
            $games = DB::table(self::GAME_TABLE)
                ->where(self::GAME_CHILD, $childId)
                ->whereBetween(self::GAME_DATE, $this->range($from, $to));

            $figures['crTotalGameSessions'] = (clone $games)->count();
            $figures['crTotalStars'] = (int) (clone $games)->sum(self::GAME_STARS);
        }

        return $figures;
    }

    /** BR-R09: figures for a System Usage Report. */
    public function usageFigures(string $from, string $to): array
    {
        $figures = [
            'urTotalChildren' => 0,
            'urTotalScreenings' => 0,
            'urLowRiskCount' => 0,
            'urMediumRiskCount' => 0,
            'urHighRiskCount' => 0,
            'urTotalGameSessions' => $this->gameSessionCount($from, $to),
        ];

        if ($this->hasScreenings()) {
            $screenings = $this->screenings($from, $to);

            $byRisk = (clone $screenings)
                ->select(self::SCREENING_RISK, DB::raw('COUNT(*) AS total'))
                ->groupBy(self::SCREENING_RISK)
                ->pluck('total', self::SCREENING_RISK);

            $figures['urTotalChildren'] = (clone $screenings)->distinct()->count(self::SCREENING_CHILD);
            $figures['urTotalScreenings'] = (clone $screenings)->count();
            $figures['urLowRiskCount'] = (int) ($byRisk['Low'] ?? 0);
            $figures['urMediumRiskCount'] = (int) ($byRisk['Medium'] ?? 0);
            $figures['urHighRiskCount'] = (int) ($byRisk['High'] ?? 0);
        }

        return $figures;
    }

    public function hasChildren(): bool
    {
        return Schema::hasTable(self::CHILD_TABLE);
    }

    /**
     * Children a user may pick (BR-R03, BR-R04).
     * Each item has cID, cName and cDateOfBirth.
     */
    public function childrenFor(string $role, int $userId): Collection
    {
        if (! $this->hasChildren()) {
            return collect();
        }

        $query = DB::table(self::CHILD_TABLE)
            ->select([
                self::CHILD_ID.' as cID',
                self::CHILD_NAME.' as cName',
                self::CHILD_DOB.' as cDateOfBirth',
            ])
            ->orderBy(self::CHILD_NAME);

        if ($role === 'parent') {
            $query->where(self::CHILD_PARENT, $userId);
        } elseif ($role === 'healthcare') {
            $query->whereIn(self::CHILD_ID, $this->screenedChildIds());
        }

        return $query->get();
    }

    public function childName(int $childId): ?string
    {
        if (! $this->hasChildren()) {
            return null;
        }

        return DB::table(self::CHILD_TABLE)->where(self::CHILD_ID, $childId)->value(self::CHILD_NAME);
    }

    /** BR-R04: children with at least one completed screening. */
    private function screenedChildIds(): array
    {
        if (! $this->hasScreenings()) {
            return [];
        }

        return DB::table(self::SCREENING_TABLE)
            ->where(self::SCREENING_STATUS, self::SCREENING_DONE)
            ->distinct()
            ->pluck(self::SCREENING_CHILD)
            ->all();
    }

    private function gameSessionCount(string $from, string $to): int
    {
        if (Schema::hasTable(self::GAME_TABLE)) {
            return DB::table(self::GAME_TABLE)->whereBetween(self::GAME_DATE, $this->range($from, $to))->count();
        }

        if (Schema::hasTable(self::GAME_RESULT_TABLE)) {
            return DB::table(self::GAME_RESULT_TABLE)->whereBetween('created_at', $this->range($from, $to))->count();
        }

        return 0;
    }

    private function hasScreenings(): bool
    {
        return Schema::hasTable(self::SCREENING_TABLE);
    }

    private function screenings(string $from, string $to)
    {
        return DB::table(self::SCREENING_TABLE)
            ->where(self::SCREENING_STATUS, self::SCREENING_DONE)
            ->whereBetween(self::SCREENING_DATE, $this->range($from, $to));
    }

    private function range(string $from, string $to): array
    {
        return [$from.' 00:00:00', $to.' 23:59:59'];
    }
}
