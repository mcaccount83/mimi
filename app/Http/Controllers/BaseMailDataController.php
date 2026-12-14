<?php

namespace App\Http\Controllers;

use App\Services\PositionConditionsService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class BaseMailDataController extends Controller
{
    public function __construct(
        protected UserController $userController,
        protected BaseChapterController $baseChapterController,
        protected BaseCoordinatorController $baseCoordinatorController,
        protected PositionConditionsService $positionConditionsService,
    ) {}

    public function getUserData(array $user): array
    {
        return [
            'userName' => $user['userName'],
            'userPosition' => $user['cdPosition'],
            'userConfName' => $user['confName'],
            'userConfDesc' => $user['confDesc'],
            'userEmail' => $user['userEmail'],
        ];
    }

    public function getMessageData(array $input): array
    {
        return [
            'founderEmail' => $input['founderEmail'] ?? null,
            'founderFirstName' => $input['founderFirstName'] ?? null,
            'founderLastName' => $input['founderLastName'] ?? null,
            'boundaryDetails' => $input['boundaryDetails'] ?? null,
            'nameDetails' => $input['nameDetails'] ?? null,
            'message' => $input['message'] ?? null,
            'subject' => $input['subject'] ?? null,
        ];
    }

    public function getInquiryData(object $inqDetails)
    {
        return [
            'inquiryFirstName' => $inqDetails->inquiry_first_name,
            'inquiryLastName' => $inqDetails->inquiry_last_name,
            'inquiryEmail' => $inqDetails->inquiry_email,
            'inquiryPhone' => $inqDetails->inquiry_phone,
            'inquiryAddress' => $inqDetails->inquiry_address,
            'inquiryCity' => $inqDetails->inquiry_city,
            'inquiryState' => $inqDetails->inquirystate->state_short_name,
            'inquiryZip' => $inqDetails->inquiry_zip,
            'inquiryCountry' => $inqDetails->inquirycountry->short_name,
            'inquiryCounty' => $inqDetails->inquiry_county,
            'inquiryTownship' => $inqDetails->inquiry_township,
            'inquiryArea' => $inqDetails->inquiry_area,
            'inquirySchool' => $inqDetails->inquiry_school,
            'inquiryComments' => $inqDetails->inquiry_comments,
            'stateLong' => $inqDetails->state->state_long_name,
            'stateShort' => $inqDetails->state->state_short_name,
            'confDesc' => $inqDetails->state->conference->conference_description,
            'regionName' => $inqDetails->state->region->long_name,
            'inquiriesCoordEmail' => $inqDetails->regioninquiry->inquiries_email,
        ];
    }

    public function getChapterData(object $chDetails, string $stateShortName): array
    {
        return [
            'chapterName' => $chDetails->name,
            'chapterNameSanitized' => $chDetails->sanitized_name,
            // 'stateId' => (int)$chDetails->state_id,
            'chapterState' => $stateShortName,
            // 'chapterState' => $chDetails->state->state_short_name,
            // 'chapterCountry' => $chDetails->country->short_name,
            'chapterConf' => $chDetails->state->conference_id,
            'chapterEIN' => $chDetails->ein,
            'chapterBoundaries' => $chDetails->territory,
            'chapterStatus' => $chDetails->status->chapter_status,
            'chapterNotes' => $chDetails->notes,
            'chapterInquiriesContact' => $chDetails->inquiries_contact,
            'chapterInquiriesNotes' => $chDetails->inquiries_note,
            'chapterEmail' => $chDetails->email,
            'chapterPOBox' => $chDetails->po_box,
            'chapterAdditionalInfo' => $chDetails->additional_info,
            'chapterWebsiteURL' => $chDetails->website_url,
            'chapterWebsiteStatus' => $chDetails->website?->link_status,
            'egroup' => $chDetails->egroup,
            'facebook' => $chDetails->social1,
            'twitter' => $chDetails->social2,
            'instagram' => $chDetails->social3,
        ];
    }

    public function getPresData(object $PresDetails)
    {
        return [
            'presFirstName' => $PresDetails->first_name,
            'presName' => $PresDetails->first_name.' '.$PresDetails->last_name,
            'presAddress' => $PresDetails->street_address,
            'presCity' => $PresDetails->city,
            'stateId' => (int) $PresDetails->state_id,
            'presState' => $PresDetails->state?->state_short_name,
            'presCountry' => $PresDetails->country?->short_name,
            'presZip' => $PresDetails->zip,
            'presPhone' => $PresDetails->phone,
            'presEmail' => $PresDetails->email,
        ];
    }

    public function getBoardData(object $borDetails)
    {
        return [
            'boardName' => $borDetails->first_name.' '.$borDetails->last_name,
            'boardAddress' => $borDetails->street_address,
            'boardCity' => $borDetails->city,
            'stateId' => (int) $borDetails->state_id,
            'boardState' => $borDetails->state?->state_short_name,
            'boardCountry' => $borDetails->country?->short_name,
            'boardZip' => $borDetails->zip,
            'boardPhone' => $borDetails->phone,
            'boardEmail' => $borDetails->email,
        ];
    }

    public function getBoardEmail(object $PresDetails, object $AVPDetails, object $MVPDetails, object $TRSDetails, object $SECDetails)
    {
        return [
            'presName' => $PresDetails->first_name.' '.$PresDetails->last_name,
            'presEmail' => $PresDetails->email,
            'avpName' => $AVPDetails->first_name.' '.$AVPDetails->last_name,
            'avpEmail' => $AVPDetails->email,
            'mvpName' => $MVPDetails->first_name.' '.$MVPDetails->last_name,
            'mvpEmail' => $MVPDetails->email,
            'trsName' => $TRSDetails->first_name.' '.$TRSDetails->last_name,
            'trsEmail' => $TRSDetails->email,
            'secName' => $SECDetails->first_name.' '.$SECDetails->last_name,
            'secEmail' => $SECDetails->email,
        ];
    }

    public function getBoardUpdEmail(object $PresDetailsUpd, object $AVPDetailsUpd, object $MVPDetailsUpd, object $TRSDetailsUpd, object $SECDetailsUpd)
    {
        return [
            'presNameUpd' => $PresDetailsUpd->first_name.' '.$PresDetailsUpd->last_name,
            'presEmailUpd' => $PresDetailsUpd->email,
            'avpNameUpd' => $AVPDetailsUpd->first_name.' '.$AVPDetailsUpd->last_name,
            'avpEmailUpd' => $AVPDetailsUpd->email,
            'mvpNameUpd' => $MVPDetailsUpd->first_name.' '.$MVPDetailsUpd->last_name,
            'mvpEmailUpd' => $MVPDetailsUpd->email,
            'trsNameUpd' => $TRSDetailsUpd->first_name.' '.$TRSDetailsUpd->last_name,
            'trsEmailUpd' => $TRSDetailsUpd->email,
            'secNameUpd' => $SECDetailsUpd->first_name.' '.$SECDetailsUpd->last_name,
            'secEmailUpd' => $SECDetailsUpd->email,
        ];
    }

    public function getCoordDetailsData(object $cdDetails)
    {
        return [
            'cdName' => $cdDetails->first_name.' '.$cdDetails->last_name,
            'cdEmail' => $cdDetails->email,
            'cdPhone' => $cdDetails->phone,
        ];
    }

    public function getCoordChapterData(string $conferenceDescription, string $regionLongName, object $chList): array
    {
        return [
            'cdConf' => $conferenceDescription,
            'cdRegion' => $regionLongName,
            'cdChapters' => $chList,
        ];
    }

    public function getCoordReportToData(string $RptFName, string $RptLName, string $ReportTo, string $ReportEmail, string $ReportPhone): array
    {
        return [
            'cdReportFName' => $RptFName,
            'cdReportLName' => $RptLName,
            'cdReportTo' => $ReportTo,
            'cdReportEmail' => $ReportEmail,
            'cdReportPhone' => $ReportPhone,
        ];
    }

    public function getPCData(object $pcDetails)
    {
        return [
            'pcEmail' => $pcDetails->email,
            'pcName' => $pcDetails->first_name.' '.$pcDetails->last_name,
        ];
    }

    public function getRCData(object $rcDetails)
    {
        return [
            'rcEmail' => $rcDetails->email,
            'rcName' => $rcDetails->first_name.' '.$rcDetails->last_name,
            // 'rcPosition' => $rcDetails->position->position,
        ];
    }

    public function getCDData(object $cdDetails)
    {
        return [
            'cdEmail' => $cdDetails->email,
            'cdName' => $cdDetails->first_name.' '.$cdDetails->last_name,
            // 'cdPosition' => $cdDetails->position->position,
        ];
    }

    public function getCCData(array $emailCCData): array
    {
        return [
            'ccEmail' => $emailCCData['cc_email'],
            'ccName' => $emailCCData['cc_fname'].' '.$emailCCData['cc_lname'],
            'ccPosition' => $emailCCData['cc_pos'],
            'ccConfName' => $emailCCData['cc_conf_name'],
            'ccConfDescription' => $emailCCData['cc_conf_desc'],
            'ccPhone' => $emailCCData['cc_phone'],
        ];
    }

    public function getEINCoorData(array $emailEINCoorData): array
    {
        return [
            'einEmail' => $emailEINCoorData['ein_email'],
            'einName' => $emailEINCoorData['ein_fname'].' '.$emailEINCoorData['ein_lname'],
            'einPhone' => $emailEINCoorData['ein_phone'],
        ];
    }

    public function getChapterUpdatedData(object $chDetailsUpd, object $pcDetailsUpd)
    {
        return [
            'chapterNameUpd' => $chDetailsUpd->name,
            'boundariesUpd' => $chDetailsUpd->territory,
            'statusUpd' => $chDetailsUpd->status->chapter_status,
            'notesUpd' => $chDetailsUpd->notes,
            'inquiriesContactUpd' => $chDetailsUpd->inquiries_contact,
            'inquiriesNotesUpd' => $chDetailsUpd->inquiries_note,
            'chapterEmailUpd' => $chDetailsUpd->email,
            'poBoxUpd' => $chDetailsUpd->po_box,
            'additionalInfoUpd' => $chDetailsUpd->additional_info,
            'websiteURLUpd' => $chDetailsUpd->website_url,
            'websiteStatusUpd' => $chDetailsUpd->website?->link_status,
            'egroupUpd' => $chDetailsUpd->egroup,
            'facebookUpd' => $chDetailsUpd->social1,
            'twitterUpd' => $chDetailsUpd->social2,
            'instagramUpd' => $chDetailsUpd->social3,
            'pcNameUpd' => $pcDetailsUpd->first_name.' '.$pcDetailsUpd->last_name,
            'pcEmailUpd' => $pcDetailsUpd->email,
        ];
    }

    public function getPresUpdatedData(object $PresDetailsUpd)
    {
        return [
            'presNameUpd' => $PresDetailsUpd->first_name.' '.$PresDetailsUpd->last_name,
            'presAddressUpd' => $PresDetailsUpd->street_address,
            'presCityUpd' => $PresDetailsUpd->city,
            'stateId' => (int) $PresDetailsUpd->state_id,
            'presState' => $PresDetailsUpd->state->state_short_name,
            'presCountry' => $PresDetailsUpd->country->short_name,
            'presZipUpd' => $PresDetailsUpd->zip,
            'presPhoneUpd' => $PresDetailsUpd->phone,
            'presEmailUpd' => $PresDetailsUpd->email,
        ];
    }

    public function getBoardUpdatedData(object $borDetailsUpd)
    {
        return [
            'borPosition' => $borDetailsUpd->position->position,
            'borNameUpd' => $borDetailsUpd->first_name.' '.$borDetailsUpd->last_name,
            'borAddressUpd' => $borDetailsUpd->street_address,
            'borCityUpd' => $borDetailsUpd->city,
            'stateId' => (int) $borDetailsUpd->state_id,
            'borState' => $borDetailsUpd->state->state_short_name,
            'borCountry' => $borDetailsUpd->country->short_name,
            'borZipUpd' => $borDetailsUpd->zip,
            'borPhoneUpd' => $borDetailsUpd->phone,
            'borEmailUpd' => $borDetailsUpd->email,
        ];
    }

    public function getPCUpdatedData(object $pcDetailsUpd)
    {
        return [
            'pcEmailUpd' => $pcDetailsUpd->email,
            'pcNameUpd' => $pcDetailsUpd->first_name.' '.$pcDetailsUpd->last_name,
        ];
    }

    public function getReportYearData(array $reportYearOptions): array
    {
        return [
            'reportYearRange' => $reportYearOptions['reportYearRange'],
            'reportYearStart' => $reportYearOptions['reportYearStart'],
            'reportYearEnd' => $reportYearOptions['reportYearEnd'],
            'boardReportRange' => $reportYearOptions['boardReportRange'],
            'boardReportStart' => $reportYearOptions['boardReportStart'],
            'boardReportEnd' => $reportYearOptions['boardReportEnd'],
            'boardReportName' => $reportYearOptions['boardReportName'],
            'financialReportName' => $reportYearOptions['financialReportName'],
            'irsFilingName' => $reportYearOptions['irsFilingName'],
        ];
    }

    public function getFinancialReportData(object $chFinancialReport)
    {
        return [
            'completedName' => $chFinancialReport->completed_name ?? null,
            'completedEmail' => $chFinancialReport->completed_email ?? null,
            'submitted' => $chFinancialReport->submitted,
        ];
    }

    public function getFinancialDocumentsData(object $chDocuments, object $chEOYDocuments, object $chIRSDocuments, object $chReportDocuments): array
    {
        return [
            'einLetterCopyReceived' => $chDocuments->ein_letter_path,
            'boardElectionReportReceived' => $chEOYDocuments->new_board_submitted,
            'financialReportReceived' => $chEOYDocuments->financial_report_received,
            'rosterPath' => $chEOYDocuments->roster_path,
            'statement1Path' => $chEOYDocuments->statement_1_path,
            'statement2Path' => $chEOYDocuments->statement_2_path,
            'final_report_received' => $chEOYDocuments->final_report_received,
            'irsPath' => $chIRSDocuments->irs_path,
            '990NSubmissionReceived' => $chIRSDocuments->irs_verified,
            'financialPdfPath' => $chReportDocuments->financial_pdf_path,
            'financialFinalPdfPath' => $chReportDocuments->final_financial_pdf_path,
        ];
    }

    public function getFinancialReportReviewData(?string $reviewer_email_message): array
    {
        return [
            'reviewerEmailMessage' => $reviewer_email_message,
        ];
    }

    public function getPaymentData(object $chPayments, array $input, string $paymentType): array
    {
        return [
            'chapterId' => $chPayments->chapter_id,
            'reregMembers' => $input['members'] ?? null,
            'reregPayment' => $input['rereg'] ?? null,
            'reregPaid' => Carbon::parse($chPayments->rereg_date)->format('m/d/Y') ?? null,
            'reregInvoice' => $chPayments->rereg_invoice,
            'sustainingDonation' => $input['sustaining'] ?? null,
            'donationInvoice' => $chPayments->donation_invoice,
            'm2mDonation' => $input['m2m'] ?? null,
            'donationInvoice' => $chPayments->m2m_invoice,
            'manualOrder' => $input['manual'] ?? null,
            'manualInvoice' => $chPayments->manual_invoice,
            'lateFee' => $input['late'] ?? null,
            'processingFee' => $input['fee'] ?? null,
            'totalPaid' => $input['total'] ?? null,
            'fname' => $input['first_name'] ?? null,
            'lname' => $input['last_name'] ?? null,
            'email' => $input['email'] ?? null,
            'paymentType' => $paymentType,
        ];
    }

    public function getShippingData(array $input, string $shippingCountry, string $shippingState): array
    {
        return [
            'ship_fname' => $input['ship_fname'] ?? null,
            'ship_lname' => $input['ship_lname'] ?? null,
            'ship_street' => $input['ship_street'] ?? null,
            'ship_city' => $input['ship_city'] ?? null,
            'ship_state' => $shippingState,
            'ship_country' => $shippingCountry,
            'ship_zip' => $input['ship_zip'] ?? null,
            'ship_company' => $input['ship_company'] ?? null,
            'ship_email' => $input['ship_email'] ?? null,
            'ship_phone' => $input['ship_phone'] ?? null,
        ];
    }

    public function getPublicPaymentData(array $input, string $invoice, string $paymentType): array
    {
        return [
            'invoice' => $invoice,
            'newchap' => $input['newchap'] ?? null,
            'sustainingDonation' => $input['sustaining'] ?? null,
            'm2mDonation' => $input['m2m'] ?? null,
            'processingFee' => $input['fee'] ?? null,
            'totalPaid' => $input['total'] ?? null,
            'fname' => $input['first_name'] ?? null,
            'lname' => $input['last_name'] ?? null,
            'email' => $input['email'] ?? null,
            'paymentType' => $paymentType,
        ];
    }

    public function getReRegData(int $startMonthId): array
    {
        $startDate = Carbon::createFromDate(null, $startMonthId, 1);
        $year = $startDate->year;
        $monthInWords = $startDate->format('F');

        $rangeEndDate = $startDate->copy()->subMonth()->endOfMonth();
        $rangeStartDate = $rangeEndDate->copy()->startOfMonth()->subYear()->addMonth();

        $rangeStartDateFormatted = $rangeStartDate->format('m/d/Y');
        $rangeEndDateFormatted = $rangeEndDate->format('m/d/Y');

        $dateOptions = $this->positionConditionsService->getDateOptions();
        $currentMonthWords = $dateOptions['currentMonthWords'];

        return [
            'startRange' => $rangeStartDateFormatted,
            'endRange' => $rangeEndDateFormatted,
            'startMonth' => $monthInWords,
            'dueMonth' => $currentMonthWords,
        ];
    }

    public function getProbationData(array $input): array
    {
        return [
            'q1_dues' => $input['q1_dues'] ?? null,
            'q1_benefit' => $input['q1_benefit'] ?? null,
            'q2_dues' => $input['q2_dues'] ?? null,
            'q2_benefit' => $input['q2_benefit'] ?? null,
            'q3_dues' => $input['q3_dues'] ?? null,
            'q3_benefit' => $input['q3_benefit'] ?? null,
            'q4_dues' => $input['q4_dues'] ?? null,
            'q4_benefit' => $input['q4_benefit'] ?? null,

            'q1_percentage' => $input['q1_percentage'] ?? null,
            'q2_percentage' => $input['q2_percentage'] ?? null,
            'q3_percentage' => $input['q3_percentage'] ?? null,
            'q4_percentage' => $input['q4_percentage'] ?? null,

            'TotalDues' => $input['TotalDues'] ?? null,
            'TotalBenefit' => $input['TotalBenefit'] ?? null,
            'TotalPercentage' => $input['TotalPercentage'] ?? null,
        ];
    }

    public function getNewChapterAppData(array $input, string $sisteredWords): array
    {
        return [
            'hear_about' => $input['ch_hearabout'] ?? null,
            'sistered' => $sisteredWords,
            'sistered_by' => $input['ch_sisteredby'] ?? null,
        ];
    }

    public function getNewChapterData(object $chDetails)
    {
        return [
            'chapterName' => $chDetails->name,
            'chapterNameSanitized' => $chDetails->sanitized_name,
            'stateId' => (int) $chDetails->state_id,
            'chapterState' => $chDetails->state->state_short_name,
            'chapterCountry' => $chDetails->country->short_name,
            'chapterConf' => $chDetails->state->conference_id,
            'chapterBoundaries' => $chDetails->territory,
            'chapterInquiriesContact' => $chDetails->inquiries_contact,
            'chapterStatus' => $chDetails->status->chapter_status,
            'founderName' => $chDetails->pendingPresident->first_name.' '.$chDetails->pendingPresident->last_name,
            'founderEmail' => $chDetails->pendingPresident->email,
            'founderPhone' => $chDetails->pendingPresident->phone,
            'founderAddress' => $chDetails->pendingPresident->street_address,
            'founderCity' => $chDetails->pendingPresident->city,
            'founderState' => $chDetails->pendingPresident->state->state_short_name,
            'founderZip' => $chDetails->pendingPresident->zip,
            'founderCountry' => $chDetails->pendingPresident->country->short_name,
        ];
    }

    public function getNewCoordinatorData(object $cdDetails)
    {
        return [
            'conference_id' => $cdDetails->conference_id,
            'region' => $cdDetails->region->short_name,
            'first_name' => $cdDetails->first_name,
            'last_name' => $cdDetails->last_name,
            'position' => $cdDetails->mimiPosition->position,
            'display_position' => $cdDetails->displayPosition->position,
            'email' => $cdDetails->email,
            'sec_email' => $cdDetails->sec_email,
            'report_id' => $cdDetails->reportsTo->first_name.' '.$cdDetails->reportsTo->last_name,
            'address' => $cdDetails->address,
            'city' => $cdDetails->city,
            'state' => $cdDetails->state->state_short_name,
            'zip' => $cdDetails->zip,
            'country' => $cdDetails->country->short_name,
            'phone' => $cdDetails->phone,
            'alt_phone' => $cdDetails->alt_phone,
            'coordinator_start_date' => $cdDetails->coordinator_start_date,
        ];
    }

    public function getNewCoordinatorAppData(array $input): array
    {
        return [
            'home_chapter' => $input['home_chapter'].', '.$input['home_state'],
            'start_date' => $input['start_date'],
            'jobs_programs' => $input['jobs_programs'],
            'helped_me' => $input['helped_me'],
            'problems' => $input['problems'],
            'why_volunteer' => $input['why_volunteer'],
            'other_volunteer' => $input['other_volunteer'],
            'special_skills' => $input['special_skills'],
            'enjoy_volunteering' => $input['enjoy_volunteering'],
            'referred_by' => $input['referred_by'] ?? null,
        ];
    }

    public function getNewGrantData(object $grantDetails)
    {
        return [
            'understood' => $grantDetails->understood,
            'member_agree' => $grantDetails->member_agree,
            'member_accept' => $grantDetails->member_accept,
            'board_name' => $grantDetails->board_name,
            'board_position' => $grantDetails->board_position,
            'board_phone' => $grantDetails->board_phone,
            'board_email' => $grantDetails->board_email,
            'first_name' => $grantDetails->first_name,
            'last_name' => $grantDetails->last_name,
            'email' => $grantDetails->email,
            'phone' => $grantDetails->phone,
            'reachable' => $grantDetails->reachable,
            'alt_phone' => $grantDetails->alt_phone ?? null,
            'address' => $grantDetails->address,
            'city' => $grantDetails->city,
            'state' => $grantDetails->state->state_short_name,
            'country' => $grantDetails->country->short_name,
            'zip' => $grantDetails->zip,
            'member_length' => $grantDetails->member_length,
            'household_members' => $grantDetails->household_members,
            'alt_address' => $grantDetails->alt_address,
            'situation_summary' => $grantDetails->situation_summary,
            'family_actions' => $grantDetails->family_actions,
            'financial_situation' => $grantDetails->financial_situation,
            'pressing_needs' => $grantDetails->pressing_needs,
            'other_needs' => $grantDetails->other_needs,
            'amount_requested' => $grantDetails->amount_requested,
            'chapter_support' => $grantDetails->chapter_support,
            'additional_info' => $grantDetails->additional_info ?? null,
            'previous_grant' => $grantDetails->previous_grant,
            'chapter_backing' => $grantDetails->chapter_backing,
            'm2m_donation' => $grantDetails->m2m_donation,
            'affirmation' => $grantDetails->affirmation,
            'submitted_at' => $grantDetails->submitted_at,
        ];
    }

    public function getGrantReviewData(object $grantDetails)
    {
        return [
            'reviewer_name' => $grantDetails->review_notes,
            'review_notes' => $grantDetails->review_notes,
            'review_complete' => $grantDetails->review_complete,
            'completed_at' => $grantDetails->completed_at,
            'grant_approved' => $grantDetails->grant_approved,
            'amount_awarded' => $grantDetails->amount_awarded,
        ];
    }
}
