<?php require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $th = ptna_translator($inc_lang); ?>
                    <tr class="results-tableheaderrow">
                        <th class="results-name"><?= $th->trans('results_name') ?></th>
                        <th class="results-region"><?= $th->trans('results_region') ?></th>
                        <th class="results-network"><?= $th->trans('results_network') ?></th>
                        <th class="results-datadate"><?= $th->trans('results_date_of_analysis') ?></th>
                        <th class="results-analyzed"><?= $th->trans('results_latest_changes') ?></th>
                        <th class="results-discussion"><?= $th->trans('configuration') ?></th>
                        <th class="results-route"><?= $th->trans('results_lines') ?></th>
                    </tr>

