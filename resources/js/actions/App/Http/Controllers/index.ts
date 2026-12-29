import MarketingController from './MarketingController'
import MaintenancePageController from './MaintenancePageController'
import SeoController from './SeoController'
import FeedController from './FeedController'
import RssController from './RssController'
import LiveSearchController from './LiveSearchController'
import ArchiveController from './ArchiveController'
import PostController from './PostController'
import AuthorController from './AuthorController'
import PostReactionController from './PostReactionController'
import ContactMessageController from './ContactMessageController'
import AnnouncementController from './AnnouncementController'
import UserDashboardController from './UserDashboardController'
import CommentController from './CommentController'
import BookmarkController from './BookmarkController'
import ReadingHistoryController from './ReadingHistoryController'
import PollController from './PollController'
import ReadingListController from './ReadingListController'
import AccountDataController from './AccountDataController'
import SessionManagementController from './SessionManagementController'
import WebPushSubscriptionController from './WebPushSubscriptionController'
import FollowController from './FollowController'
import Admin from './Admin'
import Settings from './Settings'
const Controllers = {
    MarketingController: Object.assign(MarketingController, MarketingController),
MaintenancePageController: Object.assign(MaintenancePageController, MaintenancePageController),
SeoController: Object.assign(SeoController, SeoController),
FeedController: Object.assign(FeedController, FeedController),
RssController: Object.assign(RssController, RssController),
LiveSearchController: Object.assign(LiveSearchController, LiveSearchController),
ArchiveController: Object.assign(ArchiveController, ArchiveController),
PostController: Object.assign(PostController, PostController),
AuthorController: Object.assign(AuthorController, AuthorController),
PostReactionController: Object.assign(PostReactionController, PostReactionController),
ContactMessageController: Object.assign(ContactMessageController, ContactMessageController),
AnnouncementController: Object.assign(AnnouncementController, AnnouncementController),
UserDashboardController: Object.assign(UserDashboardController, UserDashboardController),
CommentController: Object.assign(CommentController, CommentController),
BookmarkController: Object.assign(BookmarkController, BookmarkController),
ReadingHistoryController: Object.assign(ReadingHistoryController, ReadingHistoryController),
PollController: Object.assign(PollController, PollController),
ReadingListController: Object.assign(ReadingListController, ReadingListController),
AccountDataController: Object.assign(AccountDataController, AccountDataController),
SessionManagementController: Object.assign(SessionManagementController, SessionManagementController),
WebPushSubscriptionController: Object.assign(WebPushSubscriptionController, WebPushSubscriptionController),
FollowController: Object.assign(FollowController, FollowController),
Admin: Object.assign(Admin, Admin),
Settings: Object.assign(Settings, Settings),
}

export default Controllers