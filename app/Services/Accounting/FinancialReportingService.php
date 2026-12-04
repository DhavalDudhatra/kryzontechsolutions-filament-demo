<?php

namespace App\Services\Accounting;

use App\Models\Account;
use App\Models\JournalLine;
use App\Models\LegalEntity;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class FinancialReportingService
{
    /** @return array{revenue: float, expenses: float, net_profit: float} */
    public function profitAndLoss(LegalEntity $entity, ?CarbonInterface $start = null, ?CarbonInterface $end = null): array
    {
        $lines = $this->postedLines($entity, $start, $end);

        $revenue = $lines->filter(fn (JournalLine $line) => $line->account->type === 'income')
            ->sum(fn (JournalLine $line) => $this->accountSign($line));
        $expenses = $lines->filter(fn (JournalLine $line) => $line->account->type === 'expense')
            ->sum(fn (JournalLine $line) => $this->accountSign($line));

        return [
            'revenue' => round($revenue, 2),
            'expenses' => round($expenses, 2),
            'net_profit' => round($revenue - $expenses, 2),
        ];
    }

    /** @return array{assets: float, liabilities: float, equity: float, working_capital: float} */
    public function balanceSheet(LegalEntity $entity): array
    {
        $assets = $this->entityAccounts($entity, 'asset')->sum(fn (Account $account) => app(AccountingService::class)->balance($account));
        $liabilities = $this->entityAccounts($entity, 'liability')->sum(fn (Account $account) => app(AccountingService::class)->balance($account));
        $equity = $this->entityAccounts($entity, 'equity')->sum(fn (Account $account) => app(AccountingService::class)->balance($account));

        return [
            'assets' => round($assets, 2),
            'liabilities' => round($liabilities, 2),
            'equity' => round($equity, 2),
            'working_capital' => round($assets - $liabilities, 2),
        ];
    }

    /** @return array{operating_cash_flow: float} */
    public function cashFlow(LegalEntity $entity, ?CarbonInterface $start = null, ?CarbonInterface $end = null): array
    {
        $cash = $this->entityAccounts($entity, 'asset')->firstWhere('code', '1000');

        return ['operating_cash_flow' => $cash ? app(AccountingService::class)->balance($cash) : 0.00];
    }

    private function postedLines(LegalEntity $entity, ?CarbonInterface $start = null, ?CarbonInterface $end = null): Collection
    {
        return JournalLine::join('accounts', 'accounts.id', '=', 'journal_lines.account_id')
            ->join('journal_entries', 'journal_entries.id', '=', 'journal_lines.journal_entry_id')
            ->where('journal_entries.legal_entity_id', $entity->id)
            ->when($start, fn ($q) => $q->where('journal_entries.posted_at', '>=', $start->toDateTimeString()))
            ->when($end, fn ($q) => $q->where('journal_entries.posted_at', '<=', $end->toDateTimeString()))
            ->get();
    }

    private function accountSign(JournalLine $line): float
    {
        if (in_array($line->account->type, ['income', 'equity'], true)) {
            return (float) $line->credit - (float) $line->debit;
        }

        return (float) $line->debit - (float) $line->credit;
    }

    /** @return Collection<int, Account> */
    private function entityAccounts(LegalEntity $entity, string $type): Collection
    {
        $accountIds = JournalLine::join('journal_entries', 'journal_entries.id', '=', 'journal_lines.journal_entry_id')
            ->join('accounts', 'accounts.id', '=', 'journal_lines.account_id')
            ->where('journal_entries.reference_type', LegalEntity::class)
            ->where('journal_entries.reference_id', $entity->id)
            ->pluck('accounts.id')
            ->unique();

        return Account::whereIn('id', $accountIds)->where('type', $type)->get();
    }
}
