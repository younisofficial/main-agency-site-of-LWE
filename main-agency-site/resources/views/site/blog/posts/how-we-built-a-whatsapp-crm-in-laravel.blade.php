<p>WaFlow Hub started with a simple complaint from an education team: “We have more than 15 WhatsApp numbers, and we never know who has been answered.”</p>

<p>Every number lived on its own phone. Announcements went out from whichever phone was nearest. Some people got two replies, some got none, and nobody could say which announcement had actually been read. Nothing was broken exactly. It just didn’t scale.</p>

<p>This is how we built a WhatsApp CRM in Laravel that runs all of those numbers from one inbox, what we would tell anyone planning something similar, and the trade-offs you should know about before you start.</p>

<h2>What the team actually needed</h2>

<p>It is tempting to start a project like this with a feature list copied from big CRM products. We started with the daily frustrations instead, and they boiled down to five things:</p>

<ol>
    <li><strong>One inbox</strong> for every number, so the team stops juggling phones.</li>
    <li><strong>Broadcasts with proof</strong>: send an announcement to a list and see who received it and who read it.</li>
    <li><strong>A “no reply” list</strong>, so follow-ups happen on purpose rather than from memory.</li>
    <li><strong>Faster replies</strong> to the same questions that come in every day.</li>
    <li><strong>Scheduled sending and simple reports</strong>, so managers can see what is happening without asking.</li>
</ol>

<p>Everything we built maps back to one of those. That discipline is the single most useful thing we can pass on: if a feature doesn’t fix a real daily problem, it waits.</p>

<h2>The architecture, in plain terms</h2>

<p>WaFlow Hub has two main parts that talk to each other.</p>

<h3>The Laravel and Vue application</h3>

<p>This is the part the team uses all day. Laravel handles the data (contacts, conversations, messages, broadcasts, reports), user accounts, and all the background work. The interface is built in Vue.js, so the inbox feels like a chat app rather than a stack of web pages that reload every time you click.</p>

<p>MySQL stores everything. Laravel’s queues and scheduled jobs do the heavy lifting in the background: sending broadcasts, sending scheduled messages at the right time, and preparing reports without slowing down the inbox.</p>

<h3>The Node.js gateway</h3>

<p>Connecting WhatsApp numbers is a different kind of job from running a web app. It needs long-running connections and fast handling of incoming events, which is work Node.js is well suited to. So the gateway runs as its own service. It connects the numbers, passes incoming messages and status updates (delivered, seen) to the Laravel app, and sends out whatever the app asks it to.</p>

<p>Keeping these two parts separate was one of the best early decisions. The inbox can be updated without touching the connections, and a problem with one number doesn’t take the whole system down.</p>

<p>Both run on a Linux VPS that we set up and deploy to.</p>

<h2>Three features worth explaining</h2>

<h3>Broadcasts with delivery and “seen” tracking</h3>

<p>Sending a message to a long list is the easy part. The useful part is what happens afterwards. Every status update that comes back from WhatsApp is recorded against the right message and contact, so the team can open a broadcast and see who received it and who read it. That turns “did people see the announcement?” from a guess into a list.</p>

<p>Sending runs in the background through Laravel’s queue rather than inside the page the user clicked. That keeps the inbox responsive while a large broadcast is going out.</p>

<h3>The “no reply” list</h3>

<p>This sounds trivial and turned out to be one of the most used screens. It shows contacts who were messaged but haven’t replied, so someone can follow up deliberately. No spreadsheet, no memory test.</p>

<h3>AI-drafted replies, approved by a person</h3>

<p>Many incoming messages ask the same handful of questions. WaFlow Hub uses a large language model to draft a reply based on earlier conversations, and a team member reads, edits if needed, and approves it before anything is sent.</p>

<p>We were deliberate about that approval step. Fully automatic AI replies are fast until the day they confidently say something wrong to a real person. With a human approving, the team gets most of the speed and keeps control of what goes out under their name.</p>

<h2>What we would tell anyone building something similar</h2>

<ul>
    <li><strong>Start from the daily pain, not a feature list.</strong> Five well-built features beat twenty half-built ones.</li>
    <li><strong>Separate the messaging connection from the business app.</strong> They change at different speeds and fail in different ways.</li>
    <li><strong>Queue everything that sends.</strong> Users should never wait for a broadcast to finish.</li>
    <li><strong>Store every status event.</strong> Delivery and read data is what makes the reports trustworthy.</li>
    <li><strong>Keep a human in the loop for AI.</strong> Drafts, not autopilot.</li>
</ul>

<h2>A straight word about WhatsApp connections</h2>

<p>There is more than one way to connect WhatsApp numbers to software, and the choice matters. For a business messaging customers at scale, Meta’s official WhatsApp Business Platform is the supported route. It has clear rules on opt-in, message templates and pricing. Other approaches exist and can suit internal set-ups, but they carry real risks, including numbers being restricted.</p>

<p>Which route fits depends on who you message, how many, and how much risk you can accept. We compare the two main official options in <a href="/blog/whatsapp-business-app-vs-api-uae">WhatsApp Business app vs API for UAE sales teams</a>. If anyone offers you a WhatsApp system without explaining this, ask them why.</p>

<h2>The result</h2>

<p>WaFlow Hub is in daily production use. The education team runs its WhatsApp conversations across more than 15 numbers from one inbox, sends broadcasts and can see who read them, follows up from the “no reply” list, and answers common questions faster with drafts they approve.</p>

<div class="callout">
    <p><strong>Want something like this?</strong> Read the full <a href="/work/waflow-hub">WaFlow Hub case study</a>, see our <a href="/services/crm-whatsapp-automation">CRM and WhatsApp automation</a> service, or <a href="/contact">book a free 15-minute call</a> to talk through your own set-up with the developer who built it.</p>
</div>
