<?php
?>

<div class="rhythmz-admin-wrapper min-h-screen bg-[#050505] text-slate-300 font-sans selection:bg-cyan-500/30 selection:text-cyan-200 overflow-hidden flex">
  <!-- Background Atmosphere -->
  <div class="fixed inset-0 pointer-events-none overflow-hidden z-0">
    <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-cyan-500/10 blur-[120px] rounded-full"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-purple-500/10 blur-[120px] rounded-full"></div>
    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-[0.03] mix-blend-overlay"></div>
  </div>

  <!-- Sidebar -->
  <aside 
    class="sidebar relative z-20 bg-slate-950/80 border-r border-slate-800/50 backdrop-blur-2xl flex flex-col transition-all duration-300 ease-in-out"
  >
    <div class="p-6 flex items-center space-x-3 whitespace-nowrap">
      <div class="w-8 h-8 bg-gradient-to-br from-cyan-400 to-blue-600 rounded-lg flex items-center justify-center shadow-[0_0_15px_rgba(34,211,238,0.4)]">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white"><rect width="16" height="16" x="4" y="4" rx="2"/><rect width="6" height="6" x="9" y="9" rx="1"/><path d="M15 2v2"/><path d="M15 20v2"/><path d="M2 15h2"/><path d="M2 9h2"/><path d="M20 15h2"/><path d="M20 9h2"/><path d="M9 2v2"/><path d="M9 20v2"/></svg>
      </div>
      <span class="text-xl font-bold text-white tracking-tighter">Rhythmz<span class="text-cyan-400">OS</span></span>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto whitespace-nowrap">
      <button
        data-page="welcome"
        class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg transition-all duration-200 group text-slate-400 hover:bg-slate-800/50 hover:text-slate-200"
      >
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
        <span class="font-medium tracking-wide text-sm">Dashboard</span>
      </button>

      <button
        data-page="logs"
        class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg transition-all duration-200 group text-slate-400 hover:bg-slate-800/50 hover:text-slate-200"
      >
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m7 11 2-2-2-2"/><path d="M11 13h4"/><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/></svg>
        <span class="font-medium tracking-wide text-sm">System Logs</span>
      </button>

      <button
        data-page="settings"
        class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg transition-all duration-200 group text-slate-400 hover:bg-slate-800/50 hover:text-slate-200"
      >
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.1a2 2 0 0 1-1-1.72v-.51a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg>
        <span class="font-medium tracking-wide text-sm">Configuration</span>
      </button>
    </nav>

    <div class="p-4 border-t border-slate-800/50 whitespace-nowrap">
      <div class="flex items-center space-x-3 p-3 bg-slate-900/50 rounded-xl border border-slate-800">
        <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-slate-700 to-slate-600 border border-slate-500/30"></div>
        <div class="flex-1 min-w-0">
          <p class="text-xs font-bold text-white truncate">Operator_77</p>
          <p class="text-[10px] text-slate-500 truncate uppercase tracking-widest">Level 4 Access</p>
        </div>
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-500 hover:text-red-400 cursor-pointer transition-colors"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
      </div>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="header flex-1 flex flex-col min-w-0 overflow-hidden relative z-10">
    <!-- Top Header -->
    <header class="h-16 border-b border-slate-800/50 bg-slate-950/30 backdrop-blur-md flex items-center justify-between px-8 z-10">
      <div class="flex items-center space-x-4">
        <button 
          data-state="open"
          class="menu p-2 text-slate-400 hover:text-white transition-colors"
        >
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="open" style="display: block;"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>

          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="closed" style="display: none;"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
        </button>
        <div class="hidden md:flex items-center bg-slate-900/50 border border-slate-800 rounded-full px-4 py-1.5 space-x-2 text-slate-500 focus-within:border-cyan-500/50 transition-colors">
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
          <input 
            type="text" 
            placeholder="Search systems..." 
            class="bg-transparent border-none outline-none text-xs w-48 text-slate-300 placeholder:text-slate-600"
          />
        </div>
      </div>

      <div class="flex items-center space-x-6">
        <div class="hidden lg:block text-right">
          <p class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">System Time</p>
          <p class="text-sm font-mono text-cyan-400 drop-shadow-[0_0_5px_rgba(34,211,238,0.5)]">
            10:30pm
          </p>
        </div>
        <div class="flex items-center space-x-3">
          <button class="relative p-2 text-slate-400 hover:text-white transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
            <span class="absolute top-2 right-2 w-2 h-2 bg-cyan-500 rounded-full border-2 border-slate-950"></span>
          </button>
          <div class="w-px h-6 bg-slate-800"></div>
          <div class="w-8 h-8 rounded-lg bg-slate-800 border border-slate-700 flex items-center justify-center text-slate-400">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          </div>
        </div>
      </div>
    </header>

    <?php /*<!-- Page Content -->
    <div class="flex-1 overflow-y-auto p-8 relative">
      <div class="max-w-6xl mx-auto transition-all duration-300 ease-in-out">
        <!-- Welcome Page Markup -->
        {activePage === 'welcome' && (
          <div class="space-y-8 animate-in fade-in slide-in-from-bottom-4 duration-500">
            <header>
              <h1 class="text-4xl font-bold text-white tracking-tight">
                Welcome, <span class="text-cyan-400">Operator</span>
              </h1>
              <p class="text-slate-400 mt-2">All systems are currently operational. Neural link stable at 98.4%.</p>
            </header>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
              {[
                { label: 'System Load', value: '24%', icon: <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><rect width="16" height="16" x="4" y="4" rx="2"/><rect width="6" height="6" x="9" y="9" rx="1"/><path d="M15 2v2"/><path d="M15 20v2"/><path d="M2 15h2"/><path d="M2 9h2"/><path d="M20 15h2"/><path d="M20 9h2"/><path d="M9 2v2"/><path d="M9 20v2"/></svg>, color: 'text-cyan-400' },
                { label: 'Network Traffic', value: '1.2 GB/s', icon: <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>, color: 'text-emerald-400' },
                { label: 'Security Status', value: 'Encrypted', icon: <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/></svg>, color: 'text-purple-400' },
              ].map((stat) => (
                <div
                  key={stat.label}
                  class="bg-slate-900/50 border border-slate-800 p-6 rounded-2xl backdrop-blur-xl hover:border-slate-700 transition-all group"
                >
                  <div class="flex justify-between items-start">
                    <div>
                      <p class="text-slate-500 text-xs uppercase tracking-widest font-semibold">{stat.label}</p>
                      <h3 class="text-2xl font-bold text-white mt-1">{stat.value}</h3>
                    </div>
                    <div class={`${stat.color} opacity-50 group-hover:opacity-100 transition-opacity`}>
                      {stat.icon}
                    </div>
                  </div>
                  <div class="mt-4 h-1 w-full bg-slate-800 rounded-full overflow-hidden">
                    <div 
                      class={`h-full bg-current transition-all duration-1000 ease-out ${stat.color}`}
                      style={{ width: '70%' }}
                    />
                  </div>
                </div>
              ))}
            </div>

            <section class="bg-slate-900/50 border border-slate-800 rounded-2xl p-8 backdrop-blur-xl">
              <h2 class="text-xl font-semibold text-white mb-4">Recent Activity</h2>
              <div class="space-y-4">
                {[1, 2, 3].map((_, i) => (
                  <div key={i} class="flex items-center justify-between py-3 border-b border-slate-800 last:border-0">
                    <div class="flex items-center space-x-4">
                      <div class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center text-cyan-400">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                      </div>
                      <div>
                        <p class="text-sm font-medium text-slate-200">System backup completed</p>
                        <p class="text-xs text-slate-500">2 hours ago • Automated Task</p>
                      </div>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" class="text-slate-600"><path d="m9 18 6-6-6-6"/></svg>
                  </div>
                ))}
              </div>
            </section>
          </div>
        )}

        <!-- Log Page Markup -->
        {activePage === 'logs' && (
          <div class="space-y-6 animate-in fade-in slide-in-from-bottom-4 duration-500">
            <header class="flex justify-between items-end">
              <div>
                <h1 class="text-3xl font-bold text-white tracking-tight">System Logs</h1>
                <p class="text-slate-400 mt-1">Real-time telemetry and event stream.</p>
              </div>
              <div class="flex space-x-2">
                <button class="px-3 py-1.5 text-xs font-medium bg-slate-800 text-slate-300 rounded hover:bg-slate-700 transition-colors">Export CSV</button>
                <button class="px-3 py-1.5 text-xs font-medium bg-cyan-500/20 text-cyan-400 rounded border border-cyan-500/30 hover:bg-cyan-500/30 transition-colors">Clear Logs</button>
              </div>
            </header>

            <div class="bg-slate-950 border border-slate-800 rounded-xl overflow-hidden font-mono text-xs">
              <div class="grid grid-cols-12 bg-slate-900/80 p-3 border-b border-slate-800 text-slate-500 uppercase tracking-tighter font-bold">
                <div class="col-span-3">Timestamp</div>
                <div class="col-span-2">Source</div>
                <div class="col-span-1 text-center">Level</div>
                <div class="col-span-6">Message</div>
              </div>
              <div class="divide-y divide-slate-900/50 max-h-[60vh] overflow-y-auto">
                {MOCK_LOGS.map((log) => (
                  <div key={log.id} class="grid grid-cols-12 p-3 hover:bg-slate-900/30 transition-colors group">
                    <div class="col-span-3 text-slate-500">{log.timestamp}</div>
                    <div class="col-span-2 text-cyan-400/70 group-hover:text-cyan-400 transition-colors">[{log.source}]</div>
                    <div class="col-span-1 text-center">
                      <span class={`px-1.5 py-0.5 rounded text-[10px] uppercase font-bold ${
                        log.level === 'error' ? 'bg-red-500/20 text-red-400' :
                        log.level === 'warn' ? 'bg-amber-500/20 text-amber-400' :
                        log.level === 'system' ? 'bg-purple-500/20 text-purple-400' :
                        'bg-slate-700/50 text-slate-400'
                      }`}>
                        {log.level}
                      </span>
                    </div>
                    <div class="col-span-6 text-slate-300">{log.message}</div>
                  </div>
                ))}
              </div>
            </div>
          </div>
        )}

        <!-- Settings Page Markup --> */ ?>
        <!--{activePage === 'settings' && (-->
          <div class="space-y-8 animate-in fade-in slide-in-from-bottom-4 duration-500">
            <header>
              <h1 class="text-3xl font-bold text-white tracking-tight">Configuration</h1>
              <p class="text-slate-400 mt-1">Adjust your neural interface and system parameters.</p>
            </header>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
              <section class="space-y-6">
                <div class="bg-slate-900/50 border border-slate-800 rounded-2xl p-6 backdrop-blur-xl">
                  <h2 class="text-lg font-semibold text-white mb-6 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-cyan-400"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    Profile Settings
                  </h2>
                  <div class="space-y-4">
                    <div>
                      <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Display Name</label>
                      <input 
                        type="text" 
                        defaultValue="Operator_77"
                        class="w-full bg-slate-950 border border-slate-800 rounded-lg px-4 py-2.5 text-slate-200 focus:outline-none focus:border-cyan-500/50 transition-colors"
                      />
                    </div>
                    <div>
                      <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Neural ID</label>
                      <input 
                        type="text" 
                        disabled
                        value="NX-001-992-ALPHA"
                        class="w-full bg-slate-950/50 border border-slate-800/50 rounded-lg px-4 py-2.5 text-slate-500 cursor-not-allowed"
                      />
                    </div>
                  </div>
                </div>

                <div class="bg-slate-900/50 border border-slate-800 rounded-2xl p-6 backdrop-blur-xl">
                  <h2 class="text-lg font-semibold text-white mb-6 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-cyan-400"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                    Notifications
                  </h2>
                  <div class="space-y-4">
                    <!--{[
                      { label: 'System Alerts', desc: 'Critical hardware notifications' },
                      { label: 'Neural Sync', desc: 'Updates on brain-link stability' },
                      { label: 'Network Delta', desc: 'Latency spikes and traffic reports' },
                    ].map((item) => (
                      <div key={item.label} class="flex items-center justify-between">
                        <div>
                          <p class="text-sm font-medium text-slate-200">{item.label}</p>
                          <p class="text-xs text-slate-500">{item.desc}</p>
                        </div>
                        <div class="w-10 h-5 bg-slate-800 rounded-full relative cursor-pointer">
                          <div class="absolute right-1 top-1 w-3 h-3 bg-cyan-400 rounded-full shadow-[0_0_8px_rgba(34,211,238,0.8)]"></div>
                        </div>
                      </div>
                    ))}-->
                  </div>
                </div>
              </section>

              <section class="bg-slate-900/50 border border-slate-800 rounded-2xl p-6 backdrop-blur-xl">
                <h2 class="text-lg font-semibold text-white mb-6 flex items-center gap-2">
                  <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-cyan-400"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/></svg>
                  Security Protocols
                </h2>
                <div class="space-y-6">
                  <div class="p-4 bg-cyan-500/5 border border-cyan-500/20 rounded-xl">
                    <p class="text-sm text-cyan-200 font-medium">Quantum Encryption Active</p>
                    <p class="text-xs text-cyan-400/70 mt-1">Your session is currently protected by 2048-bit lattice-based cryptography.</p>
                  </div>
                  
                  <div class="space-y-4">
                    <button class="w-full py-3 bg-slate-800 text-slate-200 rounded-xl font-medium hover:bg-slate-700 transition-colors">
                      Rotate Encryption Keys
                    </button>
                    <button class="w-full py-3 bg-red-500/10 text-red-400 border border-red-500/20 rounded-xl font-medium hover:bg-red-500/20 transition-colors">
                      Emergency System Purge
                    </button>
                  </div>
                </div>
              </section>
            </div>
          </div>
        <!--)}-->
      </div>

      <!-- App Version - Bottom Right -->
      <div class="fixed bottom-6 right-6 z-30">
        <div class="flex items-center space-x-2 px-3 py-1.5 bg-slate-950/80 border border-slate-800/50 rounded-full backdrop-blur-xl shadow-2xl">
          <div class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></div>
          <span class="text-[10px] font-mono font-bold text-slate-500 uppercase tracking-widest">
            NovaOS <span class="text-slate-300">v2.4.0-stable</span>
          </span>
        </div>
      </div>
    </div>
  </main>
</div>

<?php
